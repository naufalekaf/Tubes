
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Auth Portal - Responsive Full Page</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap');
        
        body {
            font-family: 'Poppins', sans-serif;
            margin: 0;
            padding: 0;
            overflow-x: hidden;
        }

        /* --- DESKTOP ANIMATIONS (>= 768px) --- */
        @media (min-width: 768px) {
            body { overflow: hidden; } /* Lock scroll only on desktop */
            
            .right-panel-active .sign-in-container { transform: translateX(100%); }
            .right-panel-active .sign-up-container { transform: translateX(100%); opacity: 1; z-index: 5; animation: showDesktop 0.6s; }
            .right-panel-active .overlay-container { transform: translateX(-100%); }
            .right-panel-active .overlay { transform: translateX(50%); }
            .right-panel-active .overlay-left { transform: translateX(0); }
            .right-panel-active .overlay-right { transform: translateX(20%); }

            @keyframes showDesktop {
                0%, 49.99% { opacity: 0; z-index: 1; }
                50%, 100% { opacity: 1; z-index: 5; }
            }
        }

        /* --- MOBILE BEHAVIOR (< 768px) --- */
        @media (max-width: 767px) {
            /* Sembunyikan Overlay di Mobile agar 'biasa saja' dan nyaman */
            .overlay-container {
                display: none;
            }
            
            /* Toggle visibility form di mobile */
            .sign-up-container, .sign-in-container {
                width: 100%;
                height: 100%;
                position: absolute;
                top: 0;
                left: 0;
                transition: opacity 0.4s ease, transform 0.4s ease;
            }

            /* Kondisi Default: Sign In terlihat */
            .sign-up-container {
                opacity: 0;
                pointer-events: none;
                transform: scale(0.95);
            }

            /* Kondisi Active: Sign Up terlihat */
            .right-panel-active .sign-in-container {
                opacity: 0;
                pointer-events: none;
                transform: scale(0.95);
            }
            .right-panel-active .sign-up-container {
                opacity: 1;
                pointer-events: auto;
                transform: scale(1);
                z-index: 10;
            }
        }

        /* Custom Utility */
        .form-input {
            width: 100%;
            max-width: 400px;
        }
    </style>
</head>
<body class="bg-white h-screen w-screen">

    <!-- ID: main-container - Kontainer Utama -->
    <div class="relative w-full h-full bg-white transition-all duration-700 ease-in-out" id="main-container">
        
        <!-- --- FORM REGISTER --- -->
        <div class="sign-up-container absolute top-0 left-0 h-full w-full md:w-1/2 transition-all duration-700 ease-in-out">
            <div class="flex flex-col items-center justify-center h-full px-8 md:px-12 text-center bg-white">
                <form action="/register" method="POST" class="w-full flex flex-col items-center max-w-[450px]">
                    <!-- @csrf -->
                    <h1 class="text-3xl md:text-4xl font-bold mb-4 text-gray-800">Create Account</h1>
                    <p class="text-gray-500 mb-8 md:hidden">Join us and start your journey</p>
                    
                    <div class="flex gap-4 mb-6">
                        <a href="#" class="w-12 h-12 border border-gray-200 rounded-full flex items-center justify-center text-gray-600 hover:bg-gray-50 transition-all"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" class="w-12 h-12 border border-gray-200 rounded-full flex items-center justify-center text-gray-600 hover:bg-gray-50 transition-all"><i class="fab fa-google"></i></a>
                    </div>

                    <span class="text-xs text-gray-400 mb-4">or use your email for registration</span>

                    <input type="text" name="name" placeholder="Full Name" required 
                        class="form-input bg-gray-50 border border-gray-100 p-4 my-2 rounded-2xl focus:ring-2 focus:ring-indigo-400 outline-none transition-all">
                    
                    <input type="email" name="email" placeholder="Email Address" required 
                        class="form-input bg-gray-50 border border-gray-100 p-4 my-2 rounded-2xl focus:ring-2 focus:ring-indigo-400 outline-none transition-all">
                    
                    <input type="password" name="password" placeholder="Password" required 
                        class="form-input bg-gray-50 border border-gray-100 p-4 my-2 rounded-2xl focus:ring-2 focus:ring-indigo-400 outline-none transition-all">

                    <button type="submit" class="w-full max-w-[400px] rounded-2xl bg-indigo-600 text-white text-sm font-bold py-4 px-12 tracking-wider uppercase transition-all active:scale-95 focus:outline-none mt-6 hover:bg-indigo-700 shadow-xl shadow-indigo-100">
                        Sign Up
                    </button>
                    
                    <!-- Link Toggle Khusus Mobile (Muncul hanya di mobile) -->
                    <div class="mt-10 md:hidden text-sm text-gray-600">
                        Already have an account? 
                        <button type="button" onclick="toggleAuth()" class="text-indigo-600 font-bold hover:underline ml-1">Sign In</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- --- FORM LOGIN --- -->
        <div class="sign-in-container absolute top-0 left-0 h-full w-full md:w-1/2 z-2 transition-all duration-700 ease-in-out">
            <div class="flex flex-col items-center justify-center h-full px-8 md:px-12 text-center bg-white">
                <form action="/login" method="POST" class="w-full flex flex-col items-center max-w-[450px]">
                    <!-- @csrf -->
                    <h1 class="text-3xl md:text-4xl font-bold mb-4 text-gray-800">Welcome Back</h1>
                    <p class="text-gray-500 mb-8 md:hidden">Please enter your details to sign in</p>
                    
                    <div class="flex gap-4 mb-6">
                        <a href="#" class="w-12 h-12 border border-gray-200 rounded-full flex items-center justify-center text-gray-600 hover:bg-gray-50 transition-all"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" class="w-12 h-12 border border-gray-200 rounded-full flex items-center justify-center text-gray-600 hover:bg-gray-50 transition-all"><i class="fab fa-google"></i></a>
                    </div>

                    <span class="text-xs text-gray-400 mb-4">or use your email account</span>

                    <input type="email" name="email" placeholder="Email Address" required 
                        class="form-input bg-gray-50 border border-gray-100 p-4 my-2 rounded-2xl focus:ring-2 focus:ring-indigo-400 outline-none transition-all">
                    
                    <input type="password" name="password" placeholder="Password" required 
                        class="form-input bg-gray-50 border border-gray-100 p-4 my-2 rounded-2xl focus:ring-2 focus:ring-indigo-400 outline-none transition-all">

                    <a href="#" class="text-sm text-gray-400 hover:text-indigo-600 my-4 block transition-colors">Forgot your password?</a>

                    <button type="submit" class="w-full max-w-[400px] rounded-2xl bg-indigo-600 text-white text-sm font-bold py-4 px-12 tracking-wider uppercase transition-all active:scale-95 focus:outline-none mt-4 hover:bg-indigo-700 shadow-xl shadow-indigo-100">
                        Sign In
                    </button>

                    <!-- Link Toggle Khusus Mobile (Muncul hanya di mobile) -->
                    <div class="mt-10 md:hidden text-sm text-gray-600">
                        Don't have an account? 
                        <button type="button" onclick="toggleAuth()" class="text-indigo-600 font-bold hover:underline ml-1">Sign Up</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- --- OVERLAY CONTAINER (DESKTOP ONLY) --- -->
        <!-- Tersembunyi di mobile lewat CSS @media -->
        <div class="overlay-container absolute top-0 left-1/2 w-1/2 h-full overflow-hidden transition-transform duration-700 ease-in-out z-[100]">
            
            <div class="overlay bg-gradient-to-br from-indigo-600 to-purple-700 text-white relative h-full w-[200%] -left-full transform translate-x-0 transition-transform duration-700 ease-in-out">
                
                <!-- Panel Kiri (Akan bergeser ke kanan saat Sign Up aktif) -->
                <div class="overlay-left absolute flex flex-col items-center justify-center top-0 px-12 text-center h-full w-1/2 -translate-x-1/4 transition-transform duration-700 ease-in-out">
                    <h1 class="text-4xl lg:text-5xl font-bold mb-6">Welcome Back!</h1>
                    <p class="text-lg font-light leading-relaxed mb-10 max-w-sm">To keep connected with us please login with your personal info</p>
                    <button class="rounded-full border-2 border-white bg-transparent text-white text-sm font-bold py-4 px-14 tracking-wider uppercase transition-all active:scale-95 focus:outline-none hover:bg-white hover:text-indigo-600" id="signIn">
                        Sign In
                    </button>
                </div>

                <!-- Panel Kanan (Default terlihat saat Sign In aktif) -->
                <div class="overlay-right absolute flex flex-col items-center justify-center top-0 right-0 px-12 text-center h-full w-1/2 translate-x-0 transition-transform duration-700 ease-in-out">
                    <h1 class="text-4xl lg:text-5xl font-bold mb-6">Hello, Friend!</h1>
                    <p class="text-lg font-light leading-relaxed mb-10 max-w-sm">Enter your personal details and start your journey with us</p>
                    <button class="rounded-full border-2 border-white bg-transparent text-white text-sm font-bold py-4 px-14 tracking-wider uppercase transition-all active:scale-95 focus:outline-none hover:bg-white hover:text-purple-700" id="signUp">
                        Sign Up
                    </button>
                </div>

            </div>
        </div>

    </div>

    <!-- --- JAVASCRIPT LOGIC --- -->
    <script>
        const signUpButton = document.getElementById('signUp');
        const signInButton = document.getElementById('signIn');
        const container = document.getElementById('main-container');

        // Fungsi toggle untuk kemudahan pemanggilan (digunakan di link mobile)
        function toggleAuth() {
            container.classList.toggle("right-panel-active");
        }

        // Desktop Button Listeners
        if(signUpButton) {
            signUpButton.addEventListener('click', () => {
                container.classList.add("right-panel-active");
            });
        }

        if(signInButton) {
            signInButton.addEventListener('click', () => {
                container.classList.remove("right-panel-active");
            });
        }
    </script>

</body>
</html>
