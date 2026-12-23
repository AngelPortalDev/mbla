<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Mail;
use Exception;
use Illuminate\Support\Facades\{Log, Validator};
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Http;
use App\Services\ZeptoMailService;

class MailController extends Controller
{
    public function mailEnqiry(Request $req, ZeptoMailService $zepto)
    {
        $rules = [
            'name'  => 'required|string|min:2|max:255',
            'email' => 'required|email:rfc,dns|max:255',
            'contact_no' => 'required',
            'message' => 'required',
        ];
        $messages = [
            // Name
            'name.required' => 'Please enter your name.',
            'name.string'   => 'Name must be a valid string.',
            'name.min'      => 'Name must be at least 2 characters.',
            'name.max'      => 'Name must not exceed 255 characters.',

            // Email
            'email.required' => 'Please enter your email address.',
            'email.email'    => 'Please enter a valid email address.',
            'email.max'      => 'Email must not exceed 255 characters.',

            'contact_no.required' => 'Please enter your phone number.',
            'message.required' => 'Please enter your message.',
        ];

        $validated = Validator::make($req->all(), $rules, $messages);
        if ($validated->fails()) {
            return response()->json(['code' => 202, 'remark' => $validated->errors()->first()]);
        }

        try {
            $name = isset($req->name) ? $req->input('name') : '';
            $email = isset($req->email) ? $req->input('email') : '';
            $userMessage = isset($req->message) ? $req->input('message') : '';
            $contact_no = isset($req->contact_no) ? $req->input('contact_no') : '';

            $data = ['name' => htmlspecialchars($name), 'email' => htmlspecialchars($email), 'contact_no' => htmlspecialchars($contact_no), 'user_message' => htmlspecialchars($userMessage)];
            if( app()->environment("production") ){
                $user['to'] = 'info@ascenciaFrance.mt';
            }else{
                $user['to'] = 'chetan-tester@yopmail.com';
            }

            // existing mail sending code
            // $send = Mail::send('mail', $data, function ($mail) use ($user, $email, $name) {
            //     // $message->from('amservices12info@gmail.com');
            //     $mail->from(env('MAIL_FROM_ADDRESS'));
            //     $mail->to($user['to']);
            //     $mail->subject('Enquiry Recieve from Ascencia International Website');
            //     $mail->replyTo($email, $name);
            // });
            // existing mail sending code //

            // new code to send emails via ZeptoMail API
            $bodyHtml = '
                <div style="font-family:Arial,sans-serif;color:#222;background:#f7f7f7;padding:20px;">
                    <div style="max-width:600px;margin:0 auto;background:#ffffff;border:1px solid #e0e0e0;border-radius:8px;overflow:hidden;">
                        <div style="background:#263475;color:#ffffff;padding:16px 20px;">
                            <h2 style="margin:0;font-size:20px;">Ascencia International - Contact Us Enquiry</h2>
                        </div>
                        <div style="padding:20px;">
                            <p style="margin:0 0 16px;font-size:15px;line-height:1.5;color:#333;">
                                Dear Team,
                            </p>
                            <p style="margin:0 0 16px;font-size:15px;line-height:1.5;color:#333;">
                                A new contact enquiry was submitted from the website.
                            </p>
                            <table style="width:100%;border-collapse:collapse;font-size:14px;color:#333;">
                                <tr>
                                    <td style="padding:10px 0;font-weight:700;width:150px;">Name</td>
                                    <td style="padding:10px 0;">'.htmlspecialchars($name).'</td>
                                </tr>
                                <tr style="background:#f9f9f9;">
                                    <td style="padding:10px 0;font-weight:700;">Email</td>
                                    <td style="padding:10px 0;">'.htmlspecialchars($email).'</td>
                                </tr>
                                <tr>
                                    <td style="padding:10px 0;font-weight:700;">Phone</td>
                                    <td style="padding:10px 0;">'.htmlspecialchars($contact_no).'</td>
                                </tr>
                                <tr style="background:#f9f9f9;">
                                    <td style="padding:10px 0;font-weight:700;vertical-align:top;">Message</td>
                                    <td style="padding:10px 0;white-space:pre-wrap;">'.nl2br(htmlspecialchars($userMessage)).'</td>
                                </tr>
                            </table>
                            <p style="margin:16px 0 0;font-size:14px;line-height:1.5;color:#333;">
                                Regards,<br>Ascencia International
                            </p>
                        </div>
                    </div>
                </div>
            ';

            $sent = $zepto->send(
                subject: "ENQUIRY Recieve from Ascencia International Website - $name",
                bodyHtml: $bodyHtml,
                recipientList: [$user['to']],
                cc: [],
                bcc: [],
                staticAttachments: [],
                fileAttachments:  [],
                replyToEmail: $email,
                replyToName: $name
            );
            // Example of sending an email with attachments
            // $zepto->send(
            //     subject: 'Invoice #1001',
            //     bodyHtml:  '<p>Please find your invoice attached.</p>',
            //     recipientList: ['client@example.com'],
            //     cc: ['manager@yourdomain.com'],
            //     bcc: ['records@yourdomain.com'],
            //     staticAttachments: [storage_path('app/static/terms.pdf')],
            //     fileAttachments: [storage_path('app/invoices/invoice-1001.pdf')]
            // );

            if( $sent !== true ){
                return response()->json(['code' => 400, 'remark' => 'Failed to send email. Please try again.']);
            }
            return response()->json(['code' => 200, 'remark' => 'send']);

        } catch (\Throwable $error) {

            Log::error('Error while contact us form submitted', [
                'error_msg'=> $error->getMessage(),
                'error_code'=> $error->getCode(),
                'error_line' => $error->getLine(),
                'error_file' => $error->getFile(),
                // 'error_trace' => $error->getTraceAsString()
            ]);

            // return $error;
            return response()->json(['code' => 400, 'remark' => 'Oops! Something went wrong. Please try again.']);
        }
    }

}


