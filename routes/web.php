<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MailController;
use App\Http\Controllers\EnrolformController;
use Spatie\Sitemap\SitemapGenerator;
Route::get('/', function () {
    return view('home', [
        'meta_title' => 'MBA, DBA, Masters & Degree Courses in Malta | Ascencia Malta',
        'meta_description' => 'Looking to study in Malta? Ascencia offers accredited MBA, DBA, Masters and Bachelor degrees plus English courses for international students. Apply now.',
        'meta_keywords' => "educational institution, Higher Education, English Language, Digital Campus, DBA degrees, MBA degrees, masters degrees, postgraduate programmes, bachelor degrees, diploma programmes, award certificate, Malta Higher and Further Education Authority, MQF/EQF Levels 5-8, English School, ATHE centre, RQF Levels 6-7, campuse in Paris"
    ]);
});

Route::get('/generate-sitemap', function () {
    SitemapGenerator::create(config('app.url'))
        ->writeToFile(public_path('sitemap.xml'));

    return 'Sitemap generated successfully!';
});

Route::get('/masters-of-business-administration/mba-in-leadership-excellence', function () {
    return view('masters-of-business-administration/mba-in-leadership-excellence', [
        'meta_title' => 'Master of Business Administration (MBA) | Ascencia Malta',
        'meta_description' => 'Study the MBA in Leadership Excellence at Ascencia Malta. Develop strategic leadership, critical thinking, and business skills for global career success in a dynamic environment.',
        'meta_keywords' =>"MBA in Leadership, Masters in Leadership, Strategic leadership, Critical thinking, Business skills, masters degree in leadership"

        ]);
});


Route::get('/ascencia-international', function () {
    return view('ascencia-international', [
        'meta_title' => 'About Ascencia International | Accredited Higher Education in malta',
        'meta_description' => 'Learn about Ascencia International, offering accredited higher education, English language and digital programmes across MQF Levels 5–8 in a global learning setting.',
        'meta_keywords' =>'College in Malta, Ascencia International, Higher Education Malta, Ascencia International College, Educational Institution Malta, Higher Education Institution Malta, Accredited Institution, Recognised Qualifications'
    ]);
});


Route::get('/our-team', function () {
    return view('our-team', [
        'meta_title' => 'Ascencia International Team | Experienced Faculty & Student Support',
        'meta_description' => 'Meet the expert faculty and support team at Ascencia International. Learn how experienced lecturers and staff guide students towards academic and career success today.',
        'meta_keywords' => "Ascencia International Team, Ascencia International Faculty, Academic Staff Malta, College Faculty Malta, Academic Team Malta, Student Support Team Malta, Education Professionals, Academic Team",
    ]);
});


Route::get('/postgraduate-diploma-programmes/pg-in-computer-science-blockchain-and-fintech', function () {
    return view('postgraduate-diploma-programmes/pg-in-computer-science-blockchain-and-fintech', [
        'meta_title' => 'PG Diploma in Blockchain & Fintech in Malta | 60 ECTS | Ascencia',
        'meta_description' => 'Study a PG Diploma in Blockchain and Fintech in Malta at Ascencia Malta. This 1-year, 60 ECTS, MQF Level 7 programme covers smart contracts and digital finance',
        'meta_keywords' =>'blockchain course Malta, blockchain diploma Malta, fintech course Malta, fintech diploma Malta, PG diploma blockchain Malta, PG diploma fintech Malta, blockchain and fintech course Malta, study blockchain in Malta, study fintech in Malta, postgraduate diploma Malta, blockchain graduate level programme, fintech graduate level programme, blockchain programmes, fintech programs'
    ]);
});

Route::get('/postgraduate-diploma-programmes/pg-in-computer-science-information-security-and-cryptography', function () {
    return view('postgraduate-diploma-programmes/pg-in-computer-science-information-security-and-cryptography', [
        'meta_title' => 'PG Diploma in Information Security & Cryptography in Malta | 60 ECTS | Ascencia Malta',
        'meta_description' => 'Looking to study Information Security and Cryptography in Malta? Join the Ascencia Malta 1-year PG diploma programme with 60 ECTS and build skills in cybersecurity and secure systems.',
        'meta_keywords' =>'PG Diploma in Information Security, PG Diploma in Cryptography, PG Diploma in Information Security & Cryptography, information security postgraduate diploma, cryptography postgraduate diploma programme, 1-year PG diploma programme Information Security'
    ]);
});

Route::get('/postgraduate-diploma-programmes/pg-in-computer-science-data-science-and-artificial-intelligence', function () {
    return view('postgraduate-diploma-programmes/pg-in-computer-science-data-science-and-artificial-intelligence', [
        'meta_title' => 'PG Diploma in Data Science & AI in Malta | MQF/EQF Level 7 | Ascencia Malta',
        'meta_description' => 'Study Data Science and AI in Malta at Ascencia Malta through a 1-year postgraduate diploma taught in English, designed for international students.',
        'meta_keywords' =>'PG Diploma in Data Science & AI, postgraduate diploma in data science, postgraduate diploma in artificial intelligence, pg programme in data science and ai , data science diploma postgraduate , artificial intelligence postgraduate diploma, MQF/EQF Level 7 data science programme, MQF/EQF Level 7 artificial intelligence programme'
    ]);
});

Route::get('/postgraduate-diploma-programmes/pg-in-computer-science', function () {
    return view('postgraduate-diploma-programmes/pg-in-computer-science', [
        'meta_title' => 'Postgraduate Diploma in Computer Science in Malta | MQF Level 7 | Ascencia Malta',
        'meta_description' => 'Looking to study a postgraduate diploma in Computer Science in Malta? Join Ascencia and gain advanced IT skills through a 1-year MQF Level 7 programme.',
        'meta_keywords' =>'pg diploma in computer science, postgraduate in computer science, computer science diploma postgraduate, postgraduate programme in computer science, computer science postgraduate, computer science MQF level 7 programme'
    ]);
});

Route::get('/postgraduate-diploma-programmes/pg-in-leadership-and-business-development', function () {
    return view('postgraduate-diploma-programmes/pg-in-leadership-and-business-development', [
        'meta_title' => 'PG Diploma in Leadership & Business Development in Malta | MQF 7 | Ascencia Malta',
        'meta_description' => ' Looking to study Leadership and Business Development in Malta? Join Ascencia’s 1-year, 60 ECTS, MQF Level 7 diploma taught in British English.',
        'meta_keywords' =>'PG Diploma in Leadership, PG Diploma in Business Development, leadership diploma pg programme, leadership and business development programme, leadership and business development pg programme'
    ]);
});

Route::get('/postgraduate-diploma-programmes/pg-in-international-management-and-global-business', function () {
    return view('postgraduate-diploma-programmes/pg-in-international-management-and-global-business', [
        'meta_title' => 'International Management PG Diploma in Malta | Ascencia Malta',
        'meta_description' => 'Build a global career with a PG Diploma in International Management and Global Business in Malta. Study in English at Ascencia Malta through a 1-year, 60 ECTS MQF Level 7 programme',
        'meta_keywords' =>'international management, global business, postgraduate diploma in international management Malta, PG diploma international management Malta, international management diploma Malta, global business diploma Malta, postgraduate diploma Malta, study international management in Malta, international business diploma Malta, PG diploma in global business Malta'
    ]);
});

Route::get('/postgraduate-diploma-programmes/pg-in-human-resource-management', function () {
    return view('postgraduate-diploma-programmes/pg-in-human-resource-management', [
        'meta_title' => 'PG Diploma in Human Resource Management in Malta | MQF 7 | Ascencia Malta',
        'meta_description' => 'Build your HR career in Malta with a 1-year, 60 ECTS PG Diploma in Human Resource Management at Ascencia Malta',
        'meta_keywords' =>'human resource management diploma Malta, HR diploma Malta, PG diploma human resource management Malta, postgraduate diploma HR Malta, human resources course Malta, study HR in Malta, HR management course Malta, human resource management course Malta, HR postgraduate diploma Malta,human resource management diploma'
    ]);
});

Route::get('/postgraduate-diploma-programmes/pg-in-entrepreneurship', function () {
    return view('postgraduate-diploma-programmes/pg-in-entrepreneurship', [
        'meta_title' => 'Postgraduate Diploma in Entrepreneurship at Ascencia Malta',
        'meta_description' => 'Study a Postgraduate Diploma in Entrepreneurship in Malta. Gain practical business, marketing, and venture creation skills at Ascencia Malta. Apply now.',
        'meta_keywords' =>'entrepreneurship course, business startup course, entrepreneurship diploma Malta, postgraduate diploma entrepreneurship Malta, entrepreneurship course Malta, business startup course Malta, entrepreneur course Malta, entrepreneurship postgraduate diploma Malta, study entrepreneurship in Malta, innovation and entrepreneurship course Malta, startup business course Malta, entrepreneurship postgraduate diploma'
    ]);
});

Route::get('/postgraduate-diploma-programmes/pg-in-business-administration-in-leadership-excellence', function () {
    return view('postgraduate-diploma-programmes/pg-in-business-administration-in-leadership-excellence', [
        'meta_title' => 'PG Diploma in Business Administration in Malta | 60 ECTS | Ascencia Malta',
        'meta_description' => 'Looking to study a PG Diploma in Business Administration in Malta? Join Ascencia and gain leadership skills through a 60 ECTS, MQF Level 7 programme.',
        'meta_keywords' =>'PG Diploma in Business Administration, postgraduate in business administration, business administration pg diploma programme, business administration postgraduate programme, offline business administration programme pg diploma'
    ]);
});

Route::get('/bachelor-degrees/bba-business-administration', function () {
    return view('bachelor-degrees/bba-business-administration', [
        'meta_title' => 'Study Bachelor of Business Administration at Ascencia Malta',
        'meta_description' => 'Looking for a BBA in Malta? Study Business Administration at Ascencia Malta and gain practical skills, ideal for international students.',
        'meta_keywords' =>'Bachelor of Business Administration, BBA course in malta, Bachelor of Business Administration course malta'
    ]);
});

Route::get('/bachelor-degrees/bsc-in-computer-science', function () {
    return view('bachelor-degrees/bsc-in-computer-science', [
        'meta_title' => 'BSc in Computer Science at Ascencia Malta',
        'meta_description' => 'Looking for a BSc in Computer Science in Malta? Study at Ascencia Malta and gain strong technical, scientific, and practical skills for global career opportunities.',
        'meta_keywords' =>'BSc computer science, Bachelor of Science, Bachelor in computer science malta'
    ]);
});


Route::get('/masters-of-business-administration', function () {
    return view('masters-of-business-administration', [
        'meta_title' => 'MBA in Malta | Master of Business Administration | Ascencia malta',
        'meta_description' => 'Earn an MBA in Malta at Ascencia and develop leadership, management and strategic business skills for global career opportunities and professional growth path.',
        'meta_keywords' =>'MBA in Malta, Master of Business Administration Malta, study in Malta, accredited MBA Malta, MQF Level 7 MBA, MBA leadership Malta, business management MBA Malta, Ascencia Malta MBA'
    ]);
});

Route::get('/masters-degrees', function () {
    return view('masters-degrees', [
        'meta_title' => "Master's Degrees in Malta | MSc & MA | Ascencia Malta",
        'meta_description' => 'Explore masters degrees in MSc and MA programmes at Ascencia Malta. Build advanced skills in business and IT in a global environment for international students.',
        'meta_keywords' =>"Master's degrees in Malta, Level 7 courses Malta, Higher education in Malta, MA in Malta, postgraduate degrees Malta, master's courses Malta, Ascencia Malta Master's, business and IT master's Malta"
    ]);
});

Route::get('/bachelor-degrees', function () {
    return view('bachelor-degrees', [
        'meta_title' => 'Bachelor Degrees in Malta | BBA & BSc | Ascencia Malta',
        'meta_description' => 'Explore our bachelor degrees programmes in BBA and BSc at Ascencia Malta. Gain practical skills, industry knowledge, and global career opportunities in a dynamic learning environment.',
        'meta_keywords' => "MQF Level 6 Malta, Level 6 courses Malta, BBA in Malta, BSc Computer Science Malta, business degree Malta, computer science degree Malta, bachelor courses Malta, Ascencia Malta bachelor's",
    ]);
});

Route::get('/postgraduate-diploma-programmes', function () {
    return view('postgraduate-diploma-programmes', [
        'meta_title' => 'Postgraduate Diploma Courses in Malta | Ascencia Malta',
        'meta_description' => 'Looking to study postgraduate diploma courses in Malta? Join Ascencia and build advanced skills in business, IT, and management through career-focused programmes',
        'meta_keywords' =>'MQF Level 7 Malta, postgraduate diploma courses Malta, Higher education in Malta, Level 7 courses Malta, IT postgraduate diploma Malta, Ascencia Malta postgraduate diploma, Education in Malta, postgraduate diploma courses'
    ]);
});

Route::get('/diploma-programmes', function () {
    return view('diploma-programmes', [
        'meta_title' => 'Diploma Courses in Malta | Business & IT | Ascencia malta',
        'meta_description' => 'Looking for diploma programmes in Malta? Study business or computer science at Ascencia Malta and gain practical skills in just 12 months',
        'meta_keywords' =>'MQF Level 5 Malta, diploma programmes Malta, diploma in Malta, diploma courses Malta, business diploma Malta, Level 5 courses Malta, Ascencia Malta diploma, Level 5 Diploma Malta'
    ]);
});

Route::get('/programmes', function () {
    return view('programmes', [
        'meta_title' => 'Join Accredited Programmes & Courses | Ascencia Malta',
        'meta_description' => "Join MFHEA-accredited DBA, MBA, Master's, Bachelor's and Diploma programmes at Ascencia Malta across Business, IT and Leadership, designed for career growth.",
        'meta_keywords' => "courses in Malta, accredited programmes Malta, higher education Malta, study in Malta, IT programmes Malta, MQF/EQF Levels 5-8, degree courses Malta, MBA courses Malta, master’s courses Malta, bachelor’s courses Malta",
    ]);
});



Route::get('/contact', function () {
    return view('contact', [
        'meta_title' => 'Contact Ascencia Malta | Admissions & Programme Enquiries',
        'meta_description' => 'Contact Ascencia Malta for admissions, programme enquiries, student support and guidance on studying in Malta, course options and enrolment at Paris campus.',
        'meta_keywords' => 'Contact Ascencia Malta, Study Enquiries Malta, Programme Enquiries Malta, Paris Campus Malta, College Admissions Malta, Ascencia Malta Admissions, Ascencia Malta, Study in Malta'
    ]);
});



Route::get('/diploma-programmes/undergraduate-in-computer-science', function () {
    return view('diploma-programmes/undergraduate-in-computer-science', [
        'meta_title' => 'Know more about Computer Science Diploma in Malta | Study at Ascencia Malta',
        'meta_description' => 'Study a diploma in Computer Science in Malta at Ascencia. Gain practical IT skills and a strong foundation in a supportive environment for international students',
        'meta_keywords' =>'Computer Science Diploma, Diploma in computer science, IT skills, undergraduate in computer science, Computer Science Diploma Malta, computer science diploma for international students'
    ]);
});

Route::get('/diploma-programmes/undergraduate-in-computer-networks-engineering', function () {
    return view('diploma-programmes/undergraduate-in-computer-networks-engineering', [
        'meta_title' => 'Diploma in Computer Networks Engineering in Malta | Ascencia Malta',
        'meta_description' => 'Study a diploma in Computer Networks Engineering at Ascencia Malta and gain practical IT and networking skills for a successful technical career.',
        'meta_keywords' =>'undergraduate in computer network engineering, Diploma in Computer Networks Engineering, networking skills, technical career'
    ]);
});


Route::get('/diploma-programmes/undergraduate-in-business-administration', function () {
    return view('diploma-programmes/undergraduate-in-business-administration', [
        'meta_title' => 'Diploma in Business Administration in Malta | Ascencia Malta',
        'meta_description' => 'Study a diploma in Business Administration in Malta at Ascencia. Build practical management skills in a dynamic environment designed for international students.',
        'meta_keywords' =>'Undergraduate Diploma in Business Administration in Malta, diploma after A levels, diploma after sixth form, business diploma for international students Malta, study business in Malta diploma'
    ]);
});

Route::get('/diploma-programmes/undergraduate-certificate-in-business-english', function () {
    return view('diploma-programmes/undergraduate-certificate-in-business-english', [
        'meta_title' => 'Undergraduate Certificate in Business English in Malta | Ascencia Malta',
        'meta_description' => 'Enhance your business communication skills with our undergraduate certificate in Business English in Malta at Ascencia.',
        'meta_keywords' =>'Business English certificate, certificate in Business English, business communication skills, English for business purposes, study Business English in Malta'
    ]);
});

Route::get('/masters-degrees/msc-in-business-economics', function () {
    return view('masters-degrees/msc-in-business-economics', [
        'meta_title' => 'MSc Business Economics in Malta for International Students | Ascencia Malta',
        'meta_description' => 'Start your MSc in Business Economics at Ascencia Malta. Gain practical skills in analysis, strategy, and decision-making for global career success.',
        'meta_keywords' =>'business economics course, MSc in business economics, microeconomics subject, business economics course Malta, Master of Science course in business economics'
    ]);
});

Route::get('/masters-degrees/msc-in-computer-science', function () {
    return view('masters-degrees/msc-in-computer-science', [
        'meta_title' => 'Computer Science MSc in Malta | Ascencia Malta',
        'meta_description' => 'Start your MSc in Computer Science at Ascencia Malta. Develop in-demand programming and software skills for high-growth global tech careers',
        'meta_keywords' =>'computer science master course in Malta, masters in Computer Science, MSc in Computer Science, Computer Science MSc in Malta, computer science course in Malta'
    ]);
});

Route::get('/masters-degrees/msc-in-computer-science-information-security-and-cryptography', function () {
    return view('masters-degrees/msc-in-computer-science-information-security-and-cryptography', [
        'meta_title' => 'MSc in Information Security & Cryptography in Malta | Ascencia Malta',
        'meta_description' => 'Join our MSc cybersecurity programme in Malta. This MSc programme at Ascencia Malta will help you master cryptography, network security, and system protection in a global learning environment',
        'meta_keywords' =>'information security and cryptography course syllabus, information security and cryptography malta, information security and cryptography course, master course in information security and cryptography, msc in information security and cryptography, information security and cryptography course duration, information security and cryptography course fees'
    ]);
});

Route::get('/masters-degrees/msc-in-computer-science-blockchain-and-fintech', function () {
    return view('masters-degrees/msc-in-computer-science-blockchain-and-fintech', [
        'meta_title' => 'MSc in Computer Science (Blockchain & Fintech) in Malta | Ascencia Malta',
        'meta_description' => 'Want to study Blockchain and Fintech in Malta? This MSc at Ascencia helps you develop skills in digital finance, smart contracts, and financial technology',
        'meta_keywords' =>'blockchain master course, blockchain master course in malta, fintech master course in malta, MSc in Computer Science blockchain, MSc in Computer Science fintech, master of science in fintech, master of science in blockchain, fintech master course, multidisciplinary course'
    ]);
});

Route::get('/masters-degrees/msc-in-computer-science-data-science-and-artificial-intelligence', function () {
    return view('masters-degrees/msc-in-computer-science-data-science-and-artificial-intelligence', [
        'meta_title' => 'MSc in Data Science & Artificial Intelligence in Malta | Ascencia Malta',
        'meta_description' => 'Want to study AI and Data Science in Malta? This MSc at Ascencia helps you master machine learning, big data, and real-world AI applications',
        'meta_keywords' =>'data science course in Malta, data science and artificial intelligence course fees, data science and artificial intelligence course duration, data science and artificial intelligence syllabus'
    ]);
});

Route::get('/masters-degrees/ma-in-entrepreneurship', function () {
    return view('masters-degrees/ma-in-entrepreneurship', [
        'meta_title' => 'MA in Entrepreneurship in Malta | Ascencia Malta',
        'meta_description' => 'Looking for an MA in Entrepreneurship in Malta? Study at Ascencia and build skills to launch and grow successful businesses globally',
        'meta_keywords' =>'MA in Entrepreneurship, masters in Entrepreneurship, Entrepreneurship in Malta, Entrepreneurship Course in malta, Entrepreneurship Malta, principles of entrepreneurship'
    ]);
});

Route::get('/masters-degrees/ma-in-leadership-and-business-development', function () {
    return view('masters-degrees/ma-in-leadership-and-business-development', [
        'meta_title' => 'MA in Leadership and Business Development in Malta | Ascencia Malta',
        'meta_description' => 'Want to become a business leader? Study MA in Leadership and Business Development in Malta at Ascencia and gain real-world skills for global career growth',
        'meta_keywords' =>'business development course, MA in Business Development course, Master of Arts in Leadership and Business Development, Leadership and Business Development course Malta'
    ]);
});


Route::get('/masters-degrees/ma-in-international-management-and-global-business', function () {
    return view('masters-degrees/ma-in-international-management-and-global-business', [
        'meta_title' => 'MA in International Management & Global Business in Malta | Ascencia Malta',
        'meta_description' => 'Looking to study International Management and Global Business in Malta? Join Ascencia and build skills in global strategy, marketing, and international business',
        'meta_keywords' =>'international business masters, global business degree, global business masters, business masters Europe, masters in Malta for international students, masters in international business Malta.'

    ]);
});

Route::get('/masters-degrees/ma-in-human-resource-management', function () {
    return view('masters-degrees/ma-in-human-resource-management', [
        'meta_title' => 'MA in Human Resource Management in Malta | Ascencia Malta',
        'meta_description' => 'Looking to study MA in Human Resource Management in Malta? Join Ascencia Malta and build skills in recruitment, training, and employee relations for global careers',
        'meta_keywords' =>'master in Human Resource Management, MA in Human Resource Management in Malta, human resources masters courses, MA in Human Resource Management in Malta, master in Human Resource Management Malta, Study MA in Human Resource Management, master of Arts in Human Resource'
    ]);
});

Route::get('/postgraduate-diploma-programmes/pg-in-business-economics', function () {
    return view('postgraduate-diploma-programmes/pg-in-business-economics', [
        'meta_title' => 'Postgraduate Diploma in Business Economics in Malta | Ascencia Malta',
        'meta_description' => 'Study a postgraduate diploma in Business Economics in Malta at Ascencia. Develop expertise in economic analysis, market trends, and business strategy, business economics postgraduate diploma',
        'meta_keywords' =>'Postgraduate Diploma in Business Economics, pg diploma in business economics, business economics post graduate diploma, pg programme business economics, level 7 pg programme business economics, pg economics for international student'
    ]);
});



Route::get('/fees-and-funding', function () {
    return view('fees-and-funding');
});

Route::get('/study-in-france', function () {
    return view('study-in-france', [
        'meta_title' => 'Study in France | Student Life & Benefits | Ascencia International',
        'meta_description' => 'Learn why international students choose France for its rich culture, world-class education, and diverse opportunities. Start your journey with Ascencia France.',
        'meta_keywords' =>'Student Life France, Student Experience France, Campus Life France, Education in France, Ascencia France Student Life, International Students France, Studying in France, Study in france'
    ]);
});

Route::get('/living-in-paris', function () {
    return view('living-in-paris', [
        'meta_title' => 'Living in Paris | Student Life & Benefits | Ascencia International',
        'meta_description' => 'Discover the vibrant student life in Paris. Explore cultural experiences, academic opportunities, and the unique lifestyle that makes studying in France an unforgettable journey.',
        'meta_keywords' =>'Student Life Paris, Student Experience Paris, Campus Life Paris, Education in Paris, Ascencia Paris Student Life, International Students Paris, Studying in Paris, Study in Paris'
    ]);
});

Route::get('/visa-requirements', function () {
    return view('visa-requirements', [
        'meta_title' => 'Student Visa Requirements | How to Apply for a Visa | Ascencia Malta',
        'meta_description' => 'Understand Malta study visa requirements, including documents, health insurance, accommodation proof and residence permit process with support from Ascencia Malta.',
        'meta_keywords' =>'Malta Student Visa, Malta Study Visa, Ascencia Malta Student Visa, Student Residence Permit Malta, Malta Visa Requirements for Students,  Student Visa Requirements Malta, International Student Visa Malta, student visa',
    ]);
});
// Contact us Mail Enquiry
Route::post('/mailEnqiry', [MailController::class, 'mailEnqiry']);
Route::post('/enrol-form/submit', [EnrolformController::class, 'submit']);
Route::post('/enrol-form/check-passport', [EnrolformController::class, 'checkPassport'])->middleware('throttle:30,1');
