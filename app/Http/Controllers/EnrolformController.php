<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Http;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Validation\Rule;

class EnrolformController extends Controller
{
    public function show()
    {
        $url = trim((string) config('services.enrolment.url'));
        $key = trim((string) config('services.enrolment.key'));
        $intakes = [];
        $callingCodes = [];
        $courses = [];
        $error = 'Enrolment options are currently unavailable. Please try again later.';
        $status = 503;
        if ($url !== '' && $key !== '') {
            try {
                $response = Http::withToken($key)->acceptJson()->withHeaders(['Cache-Control' => 'no-cache'])->connectTimeout(5)->timeout(10)
                    ->withoutRedirecting()->get($url);
                if ($response->successful() && $response->json('success') === true
                    && is_array($response->json('intakes')) && is_array($response->json('calling_codes'))
                    && is_array($response->json('programmes'))) {
                    $intakes = $response->json('intakes');
                    $callingCodes = $response->json('calling_codes');
                    $courses = $response->json('programmes');
                    $error = empty($intakes) ? 'No intake is currently available. Please try again later.' : '';
                    $status = 200;
                }
            } catch (ConnectionException $e) {
                Log::warning('ERP enrolment options connection failed');
            }
        }
        return response()->view('enrol-form', [
            'salesIntakes' => $intakes, 'callingCodes' => $callingCodes, 'courses' => $courses, 'intakeError' => $error,
        ], $status)->header('Cache-Control', 'no-store, no-cache, must-revalidate, private');
    }

    public function checkPassport(Request $request): JsonResponse
    {
        $url = trim((string) config('services.enrolment.url'));
        $key = trim((string) config('services.enrolment.key'));
        if ($url === '' || $key === '') {
            return response()->json(['success' => false], 503);
        }
        $data = $request->validate(['passport_number' => ['required', 'string', 'max:255']]);
        try {
            $response = Http::withToken($key)->acceptJson()->asForm()
                ->connectTimeout(5)->timeout(10)->withoutRedirecting()
                ->post($url, ['action' => 'check_passport', 'passport_number' => trim($data['passport_number'])]);
            if ($response->successful() && $response->json('success') === true
                && is_bool($response->json('exists'))) {
                return response()->json(['success' => true, 'exists' => $response->json('exists')]);
            }
        } catch (ConnectionException $e) {
            Log::warning('ERP passport check connection failed');
        }
        return response()->json(['success' => false,
            'message' => 'Unable to check passport number. Please try again.'], 503);
    }

    public function submit(Request $request): JsonResponse
    {
        $url = trim((string) config('services.enrolment.url'));
        $key = trim((string) config('services.enrolment.key'));
        if ($url === '' || $key === '') {
            return response()->json(['success' => false, 'message' => 'Enrolment submission is currently unavailable.'], 503);
        }

        // Build the full international number on the server as well as in the browser.
        $code = $request->input('phone_country_code');
        $national = $request->input('phone_national_number');
        if (is_string($code) && is_string($national)) {
            $national = preg_replace('/[\s().-]+/', '', $national);
            $request->merge(['phone_national_number' => $national, 'phone' => $code . $national]);
        }
        $validated = $request->validate([
            'submission_id'        => ['required', 'uuid'],
            'first_name'           => ['required', 'string', 'max:255'],
            'last_name'            => ['required', 'string', 'max:255'],
            'gender'               => ['required', Rule::in(['Male', 'Female', 'Prefer not to say'])],
            'dob'                  => ['required', 'date_format:d-M-Y', 'before_or_equal:today'],
            'email'                => ['required', 'email:rfc', 'max:254'],
            'phone'                => ['required', 'string', 'regex:/^\+?[0-9]{9,16}$/'],
            'phone_country_code'   => ['required', 'string', 'regex:/^\+[1-9][0-9]{0,3}$/'],
            'phone_national_number' => ['required', 'string', 'regex:/^[0-9]{6,14}$/'],
            'address_line1'        => ['required', 'string', 'max:255'],
            'address_line2'        => ['required', 'string', 'max:255'],
            'city'                 => ['nullable', 'string', 'max:255'],
            'zip'                  => ['nullable', 'string', 'max:20'],
            'country_residence'    => ['nullable', 'string', 'max:255'],
            'nationality'          => ['required', 'string', 'max:255'],
            'country_birth'        => ['required', 'string', 'max:255'],
            'course'               => ['required', 'string', 'max:255'],
            'mode_of_study'        => ['required', Rule::in(['Full Time (On-Campus)'])],
            'start_date'           => ['required', 'date_format:F Y'],
            'higher_qualification' => ['required', 'string', 'max:255'],
            'disability'           => ['required', 'string', 'max:255'],
            'criminal_conviction'  => ['required', Rule::in(['Yes', 'No'])],
            'criminal_details'     => ['required', 'string', 'max:255'],
            'passport_number'      => ['required', 'string', 'max:255'],
            'passport_copy'        => ['required', 'file', 'mimes:pdf,jpg,jpeg,png,webp', 'max:25600'],
            'declaration'          => ['required', 'array', 'size:2'],
            'declaration.*'        => ['string', 'max:500'],
            'how_heard'            => ['required', 'string', 'max:255'],
            'additional_info'      => ['nullable', 'string', 'max:65535'],
            'terms'                => ['required', Rule::in(['Agreed'])],

            // hidden fields carried over from the original form
            'intake_month'         => ['nullable', 'string', 'max:255'],
            'intake_year'          => ['nullable', 'string', 'max:255'],
            'miscellaneous'        => ['nullable', 'string', 'max:255'],
            'fees_source'          => ['nullable', 'string', 'max:255'],
            'students_source'      => ['nullable', 'string', 'max:255'],
            'agents'               => ['nullable', 'string', 'max:255'],
            'agents_contacts'      => ['nullable', 'string', 'max:255'],
        ], [
            'terms.in' => 'You must accept the terms and conditions.',
            'dob.date_format' => 'Enter a valid date.',
            'phone.regex'    => 'Enter a valid phone number.',
        ]);

        $record = collect($validated)->except(['passport_copy', 'submission_id'])->all();
        // The visible start selection is the authoritative intake.
        $intake = \DateTimeImmutable::createFromFormat('!F Y', $record['start_date']);
        $record['intake_month'] = $intake->format('F');
        $record['intake_year'] = $intake->format('Y');
        $record['students_source'] = 'Direct';
        $file = $request->file('passport_copy');
        $stream = fopen($file->getRealPath(), 'rb');
        try {
            $response = Http::withToken($key)->acceptJson()
                ->connectTimeout(5)->timeout(45)->withoutRedirecting()
                ->attach('passport_copy', $stream, $file->getClientOriginalName())
                ->post($url, [
                    'submission_id' => $validated['submission_id'],
                    'payload' => json_encode($record, JSON_THROW_ON_ERROR),
                ]);
            if ($response->successful() && $response->json('success') === true) {
                return response()->json(['success' => true]);
            }
            if (in_array($response->status(), [422, 409]) && is_array($response->json('errors'))) {
                return response()->json(['success' => false, 'errors' => $response->json('errors')], 422);
            }
            Log::warning('ERP enrolment rejected', ['status' => $response->status()]);
        } catch (ConnectionException $e) {
            Log::warning('ERP enrolment connection failed');
        } finally {
            if (is_resource($stream)) {
                fclose($stream);
            }
        }
        return response()->json(['success' => false, 'message' => 'Unable to save your enrolment. Please try again.'], 503);
    }
}
