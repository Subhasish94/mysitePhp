
<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>পবিত্র মন্দির সংস্কার উদ্যোগ | Temple Renovation Project</title>
    <!-- Load Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        /* Global Styles */
        body {
            font-family: 'Inter', Arial, sans-serif;
            background-color: #f8f9fa; /* Light background */
        }

        /* Color Customization (Orange: #ff8c00 | Maroon: #800000) */
        header, footer {
            background-color: #800000; /* Maroon */
            color: white;
        }

        h1, h2, h3, h4, h5, h6 {
            color: #800000; /* Maroon for headings */
            font-weight: 700;
            margin-top: 1rem;
            margin-bottom: 0.5rem;
        }
        
        /* Constraint: No classes on H and P tags. Styling via element selector. */
        p { 
            line-height: 1.7;
            margin-bottom: 1rem;
            color: #495057; /* Slightly darker gray for body text */
        }
        
        .section-title {
            border-bottom: 3px solid #ff8c00; /* Orange underline */
            padding-bottom: 0.5rem;
            margin-bottom: 1.5rem;
        }

        /* Button Styling */
        .btn-primary-custom {
            background-color: #ff8c00; /* Orange */
            border-color: #ff8c00;
            color: #800000; /* Maroon text on button */
            font-weight: 700;
            padding: 10px 25px;
            border-radius: 50px;
            transition: background-color 0.3s;
        }
        .btn-primary-custom:hover {
            background-color: #e07b00;
            border-color: #e07b00;
            color: #800000;
        }
        .btn-secondary-custom {
            background-color: #800000; /* Maroon */
            border-color: #800000;
            font-weight: 600;
            transition: background-color 0.3s;
        }
        .btn-secondary-custom:hover {
            background-color: #660000;
            border-color: #660000;
        }
        
        /* Progress Bar */
        .progress-bar-custom {
            background-color: #ff8c00; /* Orange fill */
        }
        
        /* Sections */
        section {
            border-radius: 1rem;
            box-shadow: 0 0.25rem 0.75rem rgba(0, 0, 0, 0.1);
        }
    </style>
</head>
<body>

    <!-- Header Section -->
    <header class="text-white shadow-lg py-5">
        <div class="container text-center">
            <h1>পবিত্র মন্দির সংস্কার উদ্যোগ 🙏</h1>
            <p class="h4 font-italic mb-4">ঐতিহ্য, সংস্কৃতি ও ভক্তিময় পরিবেশ ফিরিয়ে আনতে আমাদের এই মহাপরিচালনা।</p>
            <a href="Financial_Report.html" class="btn btn-primary-custom btn-lg shadow-lg">
                এখনই অনুদান দিন
            </a>
        </div>
    </header>

    <main class="container my-5">

        <!-- 1. Urgent Need & History Section (জরুরী প্রয়োজন ও ইতিহাস) -->
        <section class="bg-white p-4 p-md-5 mb-5" id="history">
            <h2 class="section-title text-center mb-4">মন্দিরের ইতিহাস ও জরুরি প্রয়োজন</h2>
            <div class="row text-left">
                <div class="col-md-6 mb-4 mb-md-0">
                    <h3>মন্দিরের গৌরব</h3>
                    <p>আমাদের এই মন্দিরটি প্রায় **২০০ বছরের পুরনো**। এটি শুধুমাত্র একটি উপাসনালয় নয়, আমাদের এলাকার **সাংস্কৃতিক এবং আধ্যাত্মিক কেন্দ্র**। অসংখ্য মানুষের স্মৃতি ও বিশ্বাস এর সাথে জড়িয়ে আছে। প্রজন্ম থেকে প্রজন্মান্তরে এটি আমাদের ঐতিহ্য বহন করে চলেছে। এই ঐতিহাসিক স্থাপনাটি সংরক্ষণ করা আমাদের সকলের কর্তব্য।</p>
                </div>
                <div class="col-md-6">
                    <h3>বর্তমান সমস্যা</h3>
                    <p class="text-danger font-weight-bold">দীর্ঘদিনের অবহেলা এবং প্রাকৃতিক কারণে মন্দিরের কাঠামো এখন **বিপজ্জনক অবস্থায়**।</p>
                    <ul class="list-unstyled">
                        <li><span style="color: #800000;">•</span> ছাদের বড় অংশ জীর্ণ, বর্ষার সময় জল পড়ে এবং ছাদ ধসের আশঙ্কা রয়েছে।</li>
                        <li><span style="color: #800000;">•</span> মূল দেয়ালের ফাটল ও প্লাস্টার খসে পড়ায় সৌন্দর্য এবং নিরাপত্তা বিঘ্নিত হচ্ছে।</li>
                        <li><span style="color: #800000;">•</span> জল নিকাশি ব্যবস্থা অকেজো, যা ভিত্তি (Foundation) দুর্বল করে দিচ্ছে।</li>
                    </ul>
                </div>
            </div>
        </section>

        <!-- 2. Donation Status and Progress Bar (অগ্রগতি ও লক্ষ্য) -->
        <section class="bg-light p-4 p-md-5 mb-5" id="progress">
            <h2 class="section-title text-center mb-4">তহবিল সংগ্রহের অগ্রগতি</h2>
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="progress mb-2" style="height: 28px;">
                        <!-- Progress bar value can be set dynamically here -->
                        <div class="progress-bar progress-bar-custom text-dark font-weight-bold" role="progressbar" style="width: 45%;" aria-valuenow="45" aria-valuemin="0" aria-valuemax="100">
                            ৪৫% অর্জিত
                        </div>
                    </div>
                    <div class="d-flex justify-content-between font-weight-bold text-muted mt-2">
                        <span class="text-success h5">সংগৃহীত: ₹ ৪,৫০,০০০</span>
                        <span class="text-danger h5">লক্ষ্য: ₹ ১০,০০,০০০</span>
                    </div>
                    <p class="text-center mt-4">আমাদের লক্ষ্য পূরণের জন্য আর মাত্র **₹ ৫,৫০,০০০** প্রয়োজন। এই পবিত্র কাজে আপনার অনুদান লক্ষ্যের দিকে আরও এক ধাপ এগিয়ে নিয়ে যাবে।</p>
                </div>
            </div>
        </section>
        
        <!-- 3. Renovation Timeline (সংস্কারের সময়সূচী) -->
        <section class="bg-white p-4 p-md-5 mb-5" id="timeline">
            <h2 class="section-title text-center mb-4">সংস্কারের সম্ভাব্য সময়সূচী</h2>
            <div class="row text-left">
                <div class="col-12">
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <span style="color: #800000;">১. অর্থ সংগ্রহ (জানুয়ারি - জুন ২০২৫)</span>
                            <span class="badge bg-secondary-custom">চলমান</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <span style="color: #800000;">২. ঠিকাদার নির্বাচন ও চুক্তি (জুলাই ২০২৫)</span>
                            <span class="badge bg-secondary-custom">পরিকল্পিত</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <span style="color: #800000;">৩. মূল কাঠামো মেরামত (আগস্ট - অক্টোবর ২০২৫)</span>
                            <span class="badge bg-secondary-custom">পরিকল্পিত</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <span style="color: #800000;">৪. অভ্যন্তরীণ কাজ ও সৌন্দর্য বর্ধন (নভেম্বর - ডিসেম্বর ২০২৫)</span>
                            <span class="badge bg-secondary-custom">পরিকল্পিত</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <span style="color: #800000;">৫. সমাপ্তি ও পুনঃউদ্বোধন (জানুয়ারি ২০২৬)</span>
                            <span class="badge bg-secondary-custom">লক্ষ্য</span>
                        </li>
                    </ul>
                </div>
            </div>
        </section>

        <!-- 4. Transparency and Committee (স্বচ্ছতা ও কমিটি) -->
        <section class="bg-light p-4 p-md-5 mb-5" id="committee">
            <h2 class="section-title text-center mb-4">স্বচ্ছতা ও পরিচালনা কমিটি</h2>
            <div class="row text-center">
                <div class="col-md-4 mb-4">
                    <img src="https://placehold.co/100x100/800000/FFFFFF?text=A.K.D." class="rounded-circle mx-auto mb-3" alt="Member Photo">
                    <h4 style="color: #ff8c00;">শ্রী অমল কৃষ্ণ দাস</h4>
                    <p class="font-weight-bold mb-1" style="color: #800000;">প্রকল্প প্রধান</p>
                    <p class="small text-muted">বহু বছরের সামাজিক কাজের অভিজ্ঞতা</p>
                </div>
                <div class="col-md-4 mb-4">
                    <img src="https://placehold.co/100x100/800000/FFFFFF?text=R.S." class="rounded-circle mx-auto mb-3" alt="Member Photo">
                    <h4 style="color: #ff8c00;">শ্রীমতি রীমা সেনগুপ্ত</h4>
                    <p class="font-weight-bold mb-1" style="color: #800000;">কোষাধ্যক্ষ (Financial Head)</p>
                    <p class="small text-muted">আর্থিক হিসাবরক্ষণের দায়িত্বপ্রাপ্ত</p>
                </div>
                <div class="col-md-4 mb-4">
                    <img src="https://placehold.co/100x100/800000/FFFFFF?text=S.C." class="rounded-circle mx-auto mb-3" alt="Member Photo">
                    <h4 style="color: #ff8c00;">শ্রী সুবীর চক্রবর্তী</h4>
                    <p class="font-weight-bold mb-1" style="color: #800000;">সচিব ও গণসংযোগ</p>
                    <p class="small text-muted">যোগাযোগ ও ডকুমেন্টেশন তদারকি</p>
                </div>
            </div>
            <p class="text-center mt-3 border-top pt-3">আপনার বিশ্বাস আমাদের কাছে অমূল্য। ফ্লোচার্ট অনুযায়ী, আমাদের সকল আর্থিক লেনদেন **একটি ডেডিকেটেড ব্যাঙ্ক অ্যাকাউন্ট**-এর মাধ্যমে হবে। প্রতি মাসে একটি সংক্ষিপ্ত আর্থিক বিবরণী এই ওয়েবসাইটে প্রকাশিত হবে।</p>
            <div class="text-center">
                 <a href="financial-report.html" class="btn btn-secondary-custom btn-sm">সম্পূর্ণ আর্থিক প্রতিবেদন দেখুন →</a>
            </div>
        </section>


        <!-- 5. Donor Wall Placeholder (দাতা দেওয়াল) -->
        <section class="bg-white p-4 p-md-5 mb-5 text-center" id="donors">
            <h2 class="section-title mb-4">আমাদের সম্মানিত দাতা দেওয়াল</h2>
            <p>আমাদের সকল দাতার প্রতি আমরা কৃতজ্ঞ। আপনার নাম প্রকাশে ইচ্ছুক হলে তা এখানে সম্মানিত করা হবে।</p>
            <div class="row justify-content-center">
                <div class="col-12 col-md-10">
                    <div class="alert alert-warning" role="alert">
                        <h4 class="alert-heading" style="color: #800000;">শীঘ্রই আসছে!</h4>
                        <p>সংস্কার কাজ শুরু হলে এই অংশে সকল দাতার নাম প্রকাশ করা হবে। প্রথম ১০০ জন দাতার জন্য বিশেষ স্বীকৃতি থাকবে।</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- 6. Final Call to Action -->
        <section class="bg-secondary-custom text-white p-4 p-md-5 text-center mb-5">
            <h2 class="text-white mb-4">আমাদের ঐতিহ্যকে বাঁচিয়ে রাখতে আজই আপনার সাধ্যমতো দান করুন</h2>
            <p class="h4 mb-4">আপনার সহযোগিতা ছাড়া এই কাজ অসম্ভব।</p>
            <a href="donation_page.html" class="btn btn-primary-custom btn-lg shadow-lg">
                দান করুন!
            </a>
        </section>
    </main>

    <!-- Footer -->
    <footer class="text-white p-4 text-center">
        <p class="mb-1">যোগাযোগ: <span class="font-weight-bold">+৯১ ৯৮৭৬৫ ৪৩২১০</span> | ইমেইল: <span class="font-weight-bold">contact@mondirrepair.org</span></p>
        <p class="text-sm mt-2">&copy; ২০২৪ মন্দির সংস্কার কমিটি। ভক্তিময় পরিবেশ ফিরিয়ে আনতে আমরা বদ্ধপরিকর।</p>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>