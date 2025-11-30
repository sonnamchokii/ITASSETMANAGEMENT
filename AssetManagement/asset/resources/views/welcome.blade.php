<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>IT Asset Management</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Styles -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        <style>
            /* ========================================= */
            /*      COLORS CONFIGURATION                 */
            /* ========================================= */
            :root {
                /* Requested Purple Theme */
                --main-theme-color: rgba(213, 134, 225, 0.92); 
                --main-theme-hover: rgba(180, 100, 190, 1); 
                --heading-text-color: rgb(213, 134, 225);
            }

            /* Custom Button Style */
            .custom-theme-btn {
                background-color: var(--main-theme-color) !important;
                color: white !important;
                transition: all 0.3s ease;
                border: 1px solid transparent;
            }

            .custom-theme-btn:hover {
                background-color: var(--main-theme-hover) !important;
                transform: translateY(-2px);
                box-shadow: 0 4px 6px rgba(213, 134, 225, 0.4);
            }

            /* Custom Heading Style */
            .custom-heading-text {
                color: var(--heading-text-color) !important;
            }

            /* Custom Border for Images in About Us */
            .profile-img-border {
                border: 4px solid var(--main-theme-color);
            }

            /* Custom Underline for About Us Subheadings */
            .custom-underline {
                border-bottom: 4px solid var(--main-theme-color);
                display: inline-block;
                padding-bottom: 5px;
            }

            /* Registration Modal Styles */
            .registration-success-modal {
                position: fixed; top: 0; left: 0; width: 100%; height: 100%;
                background-color: rgba(0, 0, 0, 0.6);
                display: flex; justify-content: center; align-items: center;
                z-index: 1000; visibility: hidden; opacity: 0;
                transition: visibility 0s, opacity 0.3s linear;
            }
            .registration-success-modal.show { visibility: visible; opacity: 1; }
            .registration-success-modal-content {
                background-color: white; padding: 2.5rem; border-radius: 0.5rem;
                box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1); text-align: center;
                max-width: 28rem; width: 90%;
            }
            .registration-success-modal-content h3 {
                font-size: 1.5rem; font-weight: 700; color: var(--heading-text-color); margin-bottom: 1rem;
            }
            .registration-success-modal-content .login-btn {
                display: inline-block; background-color: var(--main-theme-color);
                color: white; font-weight: 700; padding: 0.5rem 1rem;
                border-radius: 0.375rem; transition: background-color 0.15s ease-in-out;
            }
            .registration-success-modal-content .login-btn:hover { background-color: var(--main-theme-hover); }
        </style>
    </head>
    <body class="font-sans antialiased text-gray-900">
        
        <!-- Navbar -->
        <nav class="bg-white shadow-sm fixed w-full z-10">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between h-16">
                    <div class="flex">
                        <div class="flex-shrink-0 flex items-center">
                            <a href="/" class="text-2xl font-bold text-gray-800">
                                IT Asset Management
                            </a>
                        </div>
                    </div>
                    <div class="flex items-center space-x-4">
                        <a href="#" class="text-gray-600 hover:text-gray-900 px-3 py-2 rounded-md text-sm font-medium">Dashboard</a>
                        <a href="#about" class="text-gray-600 hover:text-gray-900 px-3 py-2 rounded-md text-sm font-medium">About Us</a>
                        <a href="#mission-vision" class="text-gray-600 hover:text-gray-900 px-3 py-2 rounded-md text-sm font-medium">Our Mission</a>
                        <a href="#services" class="text-gray-600 hover:text-gray-900 px-3 py-2 rounded-md text-sm font-medium">Services</a>
                        <a href="#system-overview" class="text-gray-600 hover:text-gray-900 px-3 py-2 rounded-md text-sm font-medium">System Overview</a>
                        
                        @if (Route::has('login'))
                            <div class="ml-4 flex items-center space-x-4">
                                @auth
                                    <a href="{{ url('/dashboard') }}" class="text-sm text-gray-700 underline">Dashboard</a>
                                @else
                                    @if (Route::has('register'))
                                        <a href="{{ route('register') }}" class="custom-theme-btn inline-flex items-center px-4 py-2 border border-transparent rounded-md font-semibold text-xs uppercase tracking-widest focus:outline-none focus:ring disabled:opacity-25 transition ease-in-out duration-150">Register</a>
                                    @endif
                                @endauth
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </nav>

        <!-- Main Content -->
        <main class="pt-16">
            <!-- Registration Success Modal -->
            <div id="registrationSuccessModal" class="registration-success-modal">
                <div class="registration-success-modal-content">
                    <h3 id="modalMessage">Registration successful!</h3>
                    <p>Please log in with your new account.</p>
                    <a id="modalLoginButton" href="{{ route('login') }}" class="login-btn">Go to Login</a>
                </div>
            </div>

            <!-- Hero Section -->
            <div class="relative bg-cover bg-top h-screen flex items-center justify-center text-white" style="background-image: url('{{ asset('image/welcomepage.jpeg') }}');">
                <div class="absolute inset-0 bg-black opacity-50"></div>
                <div class="relative z-10 text-center max-w-4xl px-4">
                    <h1 class="text-5xl md:text-6xl font-extrabold leading-tight mb-4 animate-fade-in-up">WELCOME TO IT ASSET MANAGEMENT PORTAL</h1>
                    <p class="text-xl md:text-2xl font-light mb-8 animate-fade-in-up delay-200">Your centralized solution for managing IT resources efficiently.</p>
                    <a href="{{ route('login') }}" class="custom-theme-btn inline-block font-bold py-3 px-8 rounded-lg shadow-lg text-lg animate-fade-in-up delay-400">Get Started</a>
                </div>
            </div>

            <!-- Streamline Section -->
            <section class="py-16 bg-gray-50" id="streamline">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 md:grid-cols-2 gap-12 items-center">
                    <div class="md:order-1">
                        <h2 class="text-4xl font-extrabold mb-6 custom-heading-text">Streamline Your IT Asset Management</h2>
                        <p class="text-lg text-gray-700 leading-relaxed mb-6">
                            The IT Asset Management Portal provides an efficient and transparent way to manage and track all IT equipment across the college. 
                            From deployment to disposal, monitor asset status, user assignments, and maintenance history in one place.
                        </p>
                        <a href="{{ route('login') }}" class="custom-theme-btn inline-block font-semibold py-3 px-6 rounded-md shadow-md text-base">Learn More</a>
                    </div>
                    <div class="md:order-2 flex justify-center">
                        <img src="https://via.placeholder.com/500x300/F3F4F6/1F2937?text=IT+Asset+Management+Illustration" alt="IT Asset Management Illustration" class="rounded-lg shadow-xl">
                    </div>
                </div>
            </section>

            <!-- ========================================== -->
            <!-- ABOUT US SECTION                           -->
            <!-- ========================================== -->
            <section id="about" class="py-16 bg-white">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <h2 class="text-4xl font-extrabold text-center mb-12 custom-heading-text">About Us</h2>
                    
                    <p class="text-lg text-gray-700 text-center mb-16 max-w-3xl mx-auto">
                        We are a passionate team from JNEC dedicated to simplifying IT asset management.
                    </p>

                    <!-- 1. MODULE TUTOR SECTION -->
                    <div class="mb-16 flex flex-col items-center">
                        <h3 class="text-2xl font-bold text-gray-800 mb-6 custom-underline">Module Tutor</h3>
                        
                        <div class="bg-gray-50 p-8 rounded-xl shadow-lg text-center max-w-lg w-full transform hover:-translate-y-1 transition duration-300">
                            <!-- TUTOR IMAGE -->
                            <img src="{{ asset('image/module tutor.jpeg') }}" alt="Module Tutor" class="w-32 h-32 rounded-full mx-auto mb-4 object-cover profile-img-border">
                            
                            <h4 class="text-xl font-bold text-gray-900">Ms. [Tashi Yangchen]</h4>
                            <p class="font-medium mb-4 custom-heading-text">Module Tutor & Mentor</p>
                            <p class="text-gray-600 italic">
                                "This project was conceptualized and developed under the expert guidance of:"
[Ms.Tashi Yangchen]
Module Tutor & Project Guide
Department of Information Technology, JNEC
"We extend our sincere gratitude for their mentorship, technical insights, and constant encouragement throughout the development lifecycle. Their guidance on System Analysis and Laravel Best Practices was instrumental in bringing this project to life."
                            </p>
                        </div>
                    </div>

                    <!-- 2. PROJECT MEMBERS SECTION -->
                    <div class="flex flex-col items-center">
                        <h3 class="text-2xl font-bold text-gray-800 mb-6 custom-underline">Project Members</h3>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-10 w-full max-w-4xl">
                            
                            <!-- MEMBER 1 -->
                            <div class="bg-gray-50 p-8 rounded-xl shadow-lg text-center transform hover:-translate-y-1 transition duration-300">
                                <!-- Using 'sonamchoki.jpg' -->
                                <img src="{{ asset('image/sonamchoki.jpg') }}" alt="Sonam Choki" class="w-32 h-32 rounded-full mx-auto mb-4 object-cover profile-img-border">
                                
                                <h4 class="text-xl font-bold text-gray-900">Sonam Choki</h4>
                                <p class="font-medium mb-2 custom-heading-text"> Full Stack Developer</p>
                                <p class="text-gray-600">
                                    "We are final-year students of the Department of Information Technology (December 2025 Cohort). This system was built as part of our final capstone project, utilizing the Laravel PHP Framework and MySQL."
                                    
Database Design, Backend Logic & Request Workflow.
"Technology is best when it brings people together and makes processes simple."

                                </p>
                            </div>

                            <!-- MEMBER 2 -->
                            <div class="bg-gray-50 p-8 rounded-xl shadow-lg text-center transform hover:-translate-y-1 transition duration-300">
                                <!-- Using placeholder image logic -->
                                <img src="{{ asset('image/WhatsApp Image 2025-04-06 at 1....jpg') }}" alt="Member 2" class="w-32 h-32 rounded-full mx-auto mb-4 object-cover profile-img-border">
                                
                                <h4 class="text-xl font-bold text-gray-900">[Member Name 2]</h4>
                                <p class="font-medium mb-2 custom-heading-text">Developer</p>
                                <p class="text-gray-600">
                                    Information Technology Student at JNEC. Focused on frontend design and user experience.
                                </p>
                            </div>

                        </div>
                    </div>
                </div>
            </section>

            <!-- Mission and Vision Section -->
            <section class="py-16 bg-gray-50" id="mission-vision">
                <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
                    <h2 class="text-4xl font-extrabold mb-12 custom-heading-text">Our Mission and Vision</h2>

                    <div class="mb-10">
                        <h3 class="text-3xl font-bold text-gray-800 mb-4">Vision</h3>
                        <p class="text-lg text-gray-700 leading-relaxed">
                            To transform the IT asset lifecycle management process into an efficient, paperless, and automated system.
                        </p>
                    </div>

                    <div>
                        <h3 class="text-3xl font-bold text-gray-800 mb-4">Mission</h3>
                        <p class="text-lg text-gray-700 leading-relaxed">
                            To provide a secure, transparent, and easily accessible platform for managing IT assets and enhancing administrative efficiency.
                        </p>
                    </div>
                </div>
            </section>

            <!-- Services Offered Section -->
            <section class="py-16 bg-white" id="services">
                <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
                    <h2 class="text-4xl font-extrabold text-center mb-12 custom-heading-text">Services Offered</h2>
                    
                    <div class="space-y-8">
                        <div>
                            <h4 class="text-xl font-bold text-gray-800 mb-2">Digital Asset Tracking</h4>
                            <p class="text-lg text-gray-700">Easily track IT assets online, specifying asset type, model, and current assignment.</p>
                        </div>
                        <div>
                            <h4 class="text-xl font-bold text-gray-800 mb-2">Asset Status Monitoring</h4>
                            <p class="text-lg text-gray-700">View real-time status of assets, including available, assigned, or under maintenance.</p>
                        </div>
                        <div>
                            <h4 class="text-xl font-bold text-gray-800 mb-2">Asset History Records</h4>
                            <p class="text-lg text-gray-700">Maintains detailed logs of all past asset assignments and movements.</p>
                        </div>
                    </div>
                </div>
            </section>

            <!-- System Overview -->
            <section class="py-16 bg-gray-50" id="system-overview">
                <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
                    <h2 class="text-4xl font-extrabold text-center mb-12 custom-heading-text">System Overview</h2>
                    <h3 class="text-3xl font-bold text-gray-800 text-center mb-8">Why Choose Us?</h3>

                    <div class="space-y-8">
                        <div>
                            <h4 class="text-xl font-bold text-gray-800 mb-2">Efficient Asset Lifecycle Management</h4>
                            <p class="text-lg text-gray-700">Apply for, track, and manage IT assets with ease.</p>
                        </div>
                        <div>
                            <h4 class="text-xl font-bold text-gray-800 mb-2">Admin Privileges</h4>
                            <p class="text-lg text-gray-700">Empowers administrators to manage users, assets, and requests effectively.</p>
                        </div>
                    </div>
                </div>
            </section>
        </main>

        <!-- Footer -->
        <footer class="bg-gray-800 py-8 text-white text-center">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <p class="text-sm">&copy; Copyright 2025 IT Asset Management. All rights reserved.</p>
                <p class="text-xs mt-2">
                    <a href="#" class="hover:underline">Privacy Policy</a> | 
                    <a href="#" class="hover:underline">Terms of Service</a>
                </p>
            </div>
        </footer>

        <!-- Scroll to Top Button -->
        <button id="scrollToTopBtn" class="fixed bottom-8 right-8 bg-purple-600 hover:bg-purple-700 text-white p-3 rounded-full shadow-lg transition-opacity duration-300 opacity-0 invisible">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18"></path></svg>
        </button>

        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const scrollToTopBtn = document.getElementById('scrollToTopBtn');
                window.onscroll = function() {
                    if (document.body.scrollTop > 100 || document.documentElement.scrollTop > 100) {
                        scrollToTopBtn.classList.remove('opacity-0', 'invisible');
                        scrollToTopBtn.classList.add('opacity-100', 'visible');
                    } else {
                        scrollToTopBtn.classList.remove('opacity-100', 'visible');
                        scrollToTopBtn.classList.add('opacity-0', 'invisible');
                    }
                };
                scrollToTopBtn.addEventListener('click', function() {
                    window.scrollTo({ top: 0, behavior: 'smooth' });
                });

                // Registration Success Modal
                const registrationSuccessModal = document.getElementById('registrationSuccessModal');
                const modalMessage = document.getElementById('modalMessage');
                const modalLoginButton = document.getElementById('modalLoginButton');
                const urlParams = new URLSearchParams(window.location.search);
                const registeredEmail = urlParams.get('registered_email');
                const hasRegistrationStatus = "{{ session('registration_status', '') }}" !== ''; 
                
                if (hasRegistrationStatus || registeredEmail) {
                    if (hasRegistrationStatus) modalMessage.textContent = "{{ session('registration_status') }}";
                    else if (registeredEmail) modalMessage.textContent = "Registration successful!";
                    registrationSuccessModal.classList.add('show');
                    if (registeredEmail) modalLoginButton.href = "{{ route('login') }}?email=" + encodeURIComponent(registeredEmail);
                }

                registrationSuccessModal.addEventListener('click', function(event) {
                    if (event.target === registrationSuccessModal) registrationSuccessModal.classList.remove('show');
                });
            });
        </script>
    </body>
</html>