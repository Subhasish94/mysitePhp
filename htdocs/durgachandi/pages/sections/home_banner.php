<!doctype html>
<html lang="bn">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>দুর্গাচণ্ডী মন্দির নবরূপায়ণ উদ্যোগ</title>
    <link href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    <style>
        :root {
            --maroon: #8b1e23;
            --gold: #c99a2e;
            --bg: #fff7ee;
            --card: #fff;
            --accent: #4b2a1f;
            --max-width: 1200px;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Hind Siliguri', sans-serif;
            background: var(--bg);
            color: var(--accent);
        }

        /* HEADER */
        header {
            background: var(--maroon);
            color: white;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px 20px;
            position: sticky;
            top: 0;
            z-index: 10;
        }

        header .logo {
            font-size: 22px;
            font-weight: 800;
        }

        nav ul {
            list-style: none;
            display: flex;
            gap: 20px;
        }

        nav a {
            color: white;
            text-decoration: none;
            font-weight: 600;
        }

        .login-btn {
            background: var(--gold);
            color: #4b2a1f;
            padding: 8px 14px;
            border-radius: 6px;
            font-weight: 700;
        }

        /* HAMBURGER MENU */
        .menu-toggle {
            display: none;
            flex-direction: column;
            cursor: pointer;
            gap: 5px;
        }

        .menu-toggle span {
            width: 25px;
            height: 3px;
            background: white;
            border-radius: 2px;
            transition: 0.3s;
        }

        nav {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        nav.active ul {
            display: flex;
        }

        nav.active .menu-toggle span:nth-child(1) {
            transform: rotate(45deg) translateY(8px);
        }

        nav.active .menu-toggle span:nth-child(2) {
            opacity: 0;
        }

        nav.active .menu-toggle span:nth-child(3) {
            transform: rotate(-45deg) translateY(-8px);
        }

        /* MOBILE NAV */
        @media (max-width: 768px) {
            nav ul {
                display: none;
                flex-direction: column;
                position: absolute;
                top: 60px;
                right: 20px;
                background: var(--maroon);
                width: 200px;
                padding: 15px;
                border-radius: 8px;
                box-shadow: 0 4px 10px rgba(0, 0, 0, 0.3);
                gap: 10px;
            }

            .menu-toggle {
                display: flex;
            }

            .login-btn {
                display: none;
            }
        }

        /* HERO */
        .hero-slider {
            width: 100%;
            height: 65vh;
            position: relative;
        }

        /* .hero-slider .swiper-slide img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        } */

        .swiper-pagination-bullet-active {
            background: var(--gold);
        }

        /* 📢 NOTICE BOARD SECTION==============================*/  */
        .notice-section {
            background: var(--bg, #fff7ee);
            padding: 60px 20px;
            border-top: 4px solid var(--maroon, #8b1e23);
            border-bottom: 4px solid var(--maroon, #8b1e23);
            text-align: center;
        }

        .notice-section .section-title {
            color: var(--maroon, #8b1e23);
            font-size: 2rem;
            font-weight: 800;
            margin-bottom: 25px;
        }

        .notice-list {
            max-height: 300px;
            overflow-y: auto;
            padding: 10px 15px;
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
            scrollbar-width: thin;
            scrollbar-color: var(--maroon, #8b1e23) #f2f2f2;
        }

        /* Scrollbar for Chrome */
        .notice-list::-webkit-scrollbar {
            width: 8px;
        }

        .notice-list::-webkit-scrollbar-thumb {
            background-color: var(--maroon, #8b1e23);
            border-radius: 10px;
        }

        .notice-list::-webkit-scrollbar-track {
            background: #f2f2f2;
        }

        .notice-item {
            background: var(--card, #fff9f5);
            border-left: 5px solid var(--maroon, #8b1e23);
            padding: 12px 15px;
            border-radius: 8px;
            margin-bottom: 12px;
            text-align: left;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .notice-item:hover {
            background: #fceae3;
            transform: scale(1.02);
        }

        .notice-item .date {
            display: block;
            color: var(--maroon, #8b1e23);
            font-weight: 700;
            margin-bottom: 6px;
            font-size: 15px;
        }

        /* ✅ Ellipsis for single-line preview */
        .notice-item p {
            margin: 0;
            color: #333;
            font-size: 16px;
            line-height: 1.6;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        /* ==============================
   🪟 POPUP (MODAL)
   ============================== */

        .notice-modal {
            display: none;
            position: fixed;
            z-index: 999;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            backdrop-filter: blur(3px);
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .notice-modal.active {
            display: flex;
            animation: fadeIn 0.3s ease;
        }

        .modal-content {
            background: var(--card, #fff9f5);
            color: var(--accent, #222);
            border-radius: 12px;
            max-width: 500px;
            width: 100%;
            padding: 25px;
            position: relative;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.2);
            animation: popIn 0.3s ease;
            text-align: left;
        }

        .modal-content h3 {
            color: var(--maroon, #8b1e23);
            margin-bottom: 12px;
            font-weight: 800;
        }

        .modal-content p {
            line-height: 1.7;
            font-size: 16px;
            color: #333;
        }

        .close-btn {
            position: absolute;
            top: 10px;
            right: 15px;
            font-size: 24p
        }

        /* MAIN SECTIONS */
        .container {
            max-width: var(--max-width);
            margin: 40px auto;
            padding: 0 20px;
        }

        .section-title {
            text-align: center;
            font-size: 26px;
            font-weight: 800;
            color: var(--maroon);
            margin-bottom: 20px;
        }

        .about,
        .members,
        .help,
        .reviews {
            margin: 40px 0;
        }

        .members .swiper-wrapper,
        .reviews .swiper-wrapper {
            height: auto !important;
        }

        .each-member {
            height: 200px;
        }

        .about p {
            text-align: center;
            font-size: 18px;
            line-height: 1.6;
        }

        /* MEMBERS & REVIEWS */
        .member-slider .swiper-slide,
        .review-slider .swiper-slide {
            text-align: center;
            background: var(--card);
            border-radius: 12px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
            padding: 20px;
        }

        .member-slider img,
        .review-slider img {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            margin-bottom: 10px;
        }

        .member-name {
            font-weight: 700;
            color: var(--maroon);
        }

        .member-role {
            font-size: 14px;
            color: gray;
        }

        /* HELP SECTION */
        .help-section {
            display: flex;
            justify-content: space-around;
            align-items: stretch;
            flex-wrap: wrap;
            background: var(--gold);
            color: #4b2a1f;
            padding: 20px;
            border-radius: 12px;
            text-align: center;
            gap: 15px;
        }

        .help-section div {
            flex: 1 1 250px;
            background: rgba(255, 255, 255, 0.2);
            padding: 15px;
            border-radius: 10px;
        }

        .help-section h3 {
            font-size: 20px;
            font-weight: 700;
            margin-bottom: 10px;
        }

        .help-section p {
            font-size: 16px;
            line-height: 1.5;
        }

        .help-section .contact-info {
            font-size: 24px;
            font-weight: 800;
        }

        .help-section .contact-info::before {
            content: "📞 ";
        }

        /* FORMS */

        .comment-section {
            background: var(--card);
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            margin-bottom: 40px;
        }

        form {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        input,
        textarea {
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-family: inherit;
            font-size: 15px;
        }

        button {
            background: var(--maroon);
            color: white;
            border: none;
            padding: 10px;
            border-radius: 6px;
            cursor: pointer;
            font-weight: 700;
            font-size: 16px;
        }

        /* FOOTER */
        footer {
            text-align: center;
            padding: 30px 20px;
            background: var(--maroon);
            color: white;
            margin-top: 40px;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 10px;
        }

        footer .links a {
            color: #fff;
            text-decoration: none;
            margin: 0 8px;
        }

        footer .social {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            justify-content: center;
        }

        /* SMALL SCREEN OPTIMIZATION */

        @media (max-width: 480px) {
            header .logo {
                font-size: 18px;
            }

            .hero-slider {
                height: 50vh;
            }

            .section-title {
                font-size: 22px;
            }



            .about p {
                font-size: 16px;
            }

            .help-section h3 {
                font-size: 18px;
            }

            .help-section p {
                font-size: 15px;
            }

            .help-section .contact-info {
                font-size: 20px;
            }

            .member-slider img,
            .review-slider img {
                width: 80px;
                height: 80px;
            }
        }
    </style>
</head>

<body>
    <header>
        <div class="logo">🙏 দুর্গাচণ্ডী মন্দির</div>
        <nav>
            <div class="menu-toggle" id="menuToggle">
                <span></span><span></span><span></span>
            </div>
            <ul>
                <li><a href="#home">হোম</a></li>
                <li><a href="#about">আমাদের সম্পর্কে</a></li>
                <li><a href="#members">সদস্য</a></li>
                <li><a href="#comments">মন্তব্য</a></li>
            </ul>
        </nav>
        <a href="#login" class="login-btn">লগইন</a>
    </header>

    <div class="hero-slider swiper">
        <div class="swiper-wrapper">
            <div class="swiper-slide"><img src="banner1.jpg" alt="Durga Temple Old" /></div>
            <div class="swiper-slide"><img src="banner2.jpg" alt="Durga Temple Renovated" /></div>
            <div class="swiper-slide"><img src="banner3.jpg" alt="Devotees Helping" /></div>
        </div>

    </div>

    <div class="container">


        <section id="about" class="about">
            <h2 class="section-title">আমাদের সম্পর্কে</h2>
            <p>দুর্গাচণ্ডী মন্দির নবরূপায়ণ উদ্যোগ একটি সামাজিক প্রকল্প যা ৩০০ বছরের প্রাচীন মা দুর্গাচণ্ডীর মন্দির পুনর্গঠনের মাধ্যমে আমাদের ঐতিহ্য ও আধ্যাত্মিক উত্তরাধিকার রক্ষায় কাজ করছে। সমাজের সকল শ্রেণির মানুষ একত্রে এ উদ্যোগকে সফল করতে অঙ্গীকারবদ্ধ।</p>
        </section>

        <section id="members" class="members">
            <h2 class="section-title">আমাদের সদস্যবৃন্দ</h2>
            <div class="swiper member-slider">
                <div class="swiper-wrapper">
                    <div class="swiper-slide">
                        <div class="each-member"><img src="member1.jpg" alt="Member 1" />
                            <div class="member-name">Member 1</div>
                            <div class="member-role">সংগঠক</div>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="each-member"><img src="member2.jpg" alt="Member 2" />
                            <div class="member-name">Member 2</div>
                            <div class="member-role">সমন্বয়ক</div>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="each-member"><img src="member3.jpg" alt="Member 3" />
                            <div class="member-name">Member 3</div>
                            <div class="member-role">অর্থ ব্যবস্থাপক</div>
                        </div>
                    </div>
                </div>
                <div class="swiper-pagination"></div>
            </div>
        </section>

        <section class="help">
            <h2 class="section-title">আপনি কিভাবে সাহায্য করতে পারেন</h2>
            <div class="help-section">
                <div>
                    <h3>অর্থ সহায়তা</h3>
                    <p>অনুদান দিয়ে মন্দির পুনর্গঠনে সহযোগিতা করুন।</p>
                </div>
                <div>
                    <h3>স্বেচ্ছাশ্রম</h3>
                    <p>নির্মাণ কাজে সরাসরি অংশগ্রহণ করুন।</p>
                </div>
                <div>
                    <h3>যোগাযোগ</h3>
                    <div class="contact-info">xxxxxx</div>
                </div>
            </div>
        </section>
        <section id="notice" class="notice-section">
            <h2 class="section-title">📢 নোটিশ বোর্ড</h2>

            <div class="notice-list">
                <div class="notice-item">
                    <span class="date">📅 ১০ নভেম্বর ২০২৫</span>
                    <p>মা দুর্গাচণ্ডীর মন্দির পুনর্গঠনের প্রথম পর্যায়ের কাজ সফলভাবে সম্পন্ন হয়েছে। সকলকে ধন্যবাদ। দুর্গাচণ্ডীর মন্দির পুনর্গঠনের প্রথম পর্যায়ের কাজ সফলভাবে সম্পন্ন হয়েছে। সকলকে ধন্যবাদ। দুর্গাচণ্ডীর মন্দির পুনর্গঠনের প্রথম পর্যায়ের কাজ সফলভাবে সম্পন্ন হয়েছে। সকলকে ধন্যবাদ। দুর্গাচণ্ডীর মন্দির পুনর্গঠনের প্রথম পর্যায়ের কাজ সফলভাবে সম্পন্ন হয়েছে। সকলকে ধন্যবাদ। দুর্গাচণ্ডীর মন্দির পুনর্গঠনের প্রথম পর্যায়ের কাজ সফলভাবে সম্পন্ন হয়েছে। সকলকে ধন্যবাদ। দুর্গাচণ্ডীর মন্দির পুনর্গঠনের প্রথম পর্যায়ের কাজ সফলভাবে সম্পন্ন হয়েছে। সকলকে ধন্যবাদ। দুর্গাচণ্ডীর মন্দির পুনর্গঠনের প্রথম পর্যায়ের কাজ সফলভাবে সম্পন্ন হয়েছে। সকলকে ধন্যবাদ। দুর্গাচণ্ডীর মন্দির পুনর্গঠনের প্রথম পর্যায়ের কাজ সফলভাবে সম্পন্ন হয়েছে। সকলকে ধন্যবাদ।</p>
                </div>

                <div class="notice-item">
                    <span class="date">📅 ১৫ নভেম্বর ২০২৫</span>
                    <p>পরবর্তী সভা অনুষ্ঠিত হবে মন্দির প্রাঙ্গণে বিকেল ৪টায়। সকল সদস্যকে উপস্থিত থাকার অনুরোধ।</p>
                </div>

                <div class="notice-item">
                    <span class="date">📅 ২০ নভেম্বর ২০২৫</span>
                    <p>নতুন অনুদান রসিদ বই প্রকাশিত হয়েছে। অনুদান প্রদানের সময় অবশ্যই রসিদ সংগ্রহ করুন।</p>
                </div>

                <div class="notice-item">
                    <span class="date">📅 ২৫ নভেম্বর ২০২৫</span>
                    <p>দীপাবলি ও লক্ষ্মী পূজা উপলক্ষে বিশেষ প্রার্থনা অনুষ্ঠিত হবে সন্ধ্যা ৬টায়।</p>
                </div>

                <div class="notice-item">
                    <span class="date">📅 ২৮ নভেম্বর ২০২৫</span>
                    <p>সদস্য নিবন্ধনের শেষ তারিখ ৩০ নভেম্বর। নতুন সদস্যদের স্বাগতম!</p>
                </div>
            </div>

            <!-- Popup Modal -->
            <div id="noticeModal" class="notice-modal">
                <div class="modal-content">
                    <span class="close-btn">&times;</span>
                    <h3 id="modalTitle"></h3>
                    <p id="modalMessage"></p>
                </div>
            </div>
        </section>
        <section class="reviews">
            <h2 class="section-title">ভক্তদের মতামত</h2>
            <div class="swiper review-slider">
                <div class="swiper-wrapper h-auto">
                    <div class="swiper-slide">
                        <p>“এই মন্দির আমাদের গর্ব। পুনর্গঠনের কাজ দেখে আনন্দিত!”</p>
                        <div class="member-name">Reviewer 1</div>
                    </div>
                    <div class="swiper-slide">
                        <p>“সকলকে অনুরোধ করি, নিজ নিজ সামর্থ্য অনুযায়ী সহযোগিতা করুন।”</p>
                        <div class="member-name">Reviewer 2</div>
                    </div>
                    <div class="swiper-slide">
                        <p>“এ এক ঐতিহাসিক দায়িত্ব — আসুন একসাথে কাজ করি।”</p>
                        <div class="member-name">Reviewer 3</div>
                    </div>
                </div>
                <div class="swiper-pagination"></div>
            </div>
        </section>
        <section class="comment-section" id="comments">
            <h2 class="section-title">মন্তব্য দিন</h2>
            <form>
                <input type="text" placeholder="আপনার নাম" required />
                <textarea rows="3" placeholder="মন্তব্য লিখুন" required></textarea>
                <button type="submit">মন্তব্য প্রকাশ করুন</button>
            </form>
        </section>
    </div>

    <footer>
        <div class="links">
            <a href="#about">আমাদের সম্পর্কে</a> |
            <a href="#members">সদস্য</a> |
            <a href="#comments">মন্তব্য</a>
        </div>
        <p>🙏 জয় মা দুর্গাচণ্ডী 🙏 | © 2025 দুর্গাচণ্ডী মন্দির নবরূপায়ণ উদ্যোগ</p>

    </footer>

    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <script>
        // Swiper Sliders
        new Swiper('.hero-slider', {
            pagination: {
                el: '.swiper-pagination',
                clickable: true
            },
            loop: true,
            autoplay: {
                delay: 3000
            }
        });
        new Swiper('.member-slider', {
            slidesPerView: 3,
            spaceBetween: 20,
            pagination: {
                el: '.member-slider .swiper-pagination',
                clickable: true
            },
            breakpoints: {
                320: {
                    slidesPerView: 1
                },
                768: {
                    slidesPerView: 2
                },
                1024: {
                    slidesPerView: 3
                }
            }
        });
        new Swiper('.review-slider', {
            slidesPerView: 2,
            spaceBetween: 20,
            pagination: {
                el: '.review-slider .swiper-pagination',
                clickable: true
            },
            breakpoints: {
                320: {
                    slidesPerView: 1
                },
                768: {
                    slidesPerView: 2
                }
            }
        });

        // Mobile Menu Toggle
        const menuToggle = document.getElementById('menuToggle');
        const nav = menuToggle.parentElement;
        menuToggle.addEventListener('click', () => nav.classList.toggle('active'));
    </script>
    <script>
        const noticeItems = document.querySelectorAll('.notice-item');
        const modal = document.getElementById('noticeModal');
        const modalTitle = document.getElementById('modalTitle');
        const modalMessage = document.getElementById('modalMessage');
        const closeBtn = document.querySelector('.close-btn');

        noticeItems.forEach(item => {
            item.addEventListener('click', () => {
                const title = item.querySelector('.date').textContent;
                const message = item.querySelector('p').textContent;
                modalTitle.textContent = title;
                modalMessage.textContent = message;
                modal.classList.add('active');
            });
        });

        closeBtn.addEventListener('click', () => modal.classList.remove('active'));
        modal.addEventListener('click', e => {
            if (e.target === modal) modal.classList.remove('active');
        });
    </script>


</body>

</html>