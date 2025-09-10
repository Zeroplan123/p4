<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Toko Sahroni - Modern Employee Management</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');

        * {
            font-family: 'Inter', sans-serif;
        }

        .hero-gradient {
            background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
        }

        .card-hover {
            transition: all 0.3s ease;
        }

        .card-hover:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 40px rgba(59, 130, 246, 0.15);
        }

        .btn-primary {
            background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%);
            transition: all 0.3s ease;
        }

        .btn-primary:hover {
            background: linear-gradient(135deg, #2563eb 0%, #1e40af 100%);
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(59, 130, 246, 0.3);
        }

        * {
            font-family: 'Inter', sans-serif;
        }

        .nav-link {
            position: relative;
            transition: all 0.3s ease;
        }

        .nav-link:after {
            content: '';
            position: absolute;
            bottom: -4px;
            left: 0;
            width: 0;
            height: 2px;
            background: #3b82f6;
            transition: width 0.3s ease;
        }

        .nav-link:hover:after {
            width: 100%;
        }

        .nav-link.active {
            color: #3b82f6;
        }

        .nav-link.active:after {
            width: 100%;
        }
    </style>
</head>

<body class="bg-white">
    <!-- Navigation -->
    <nav class="fixed w-full top-0 z-50 bg-white/95 backdrop-blur-md border-b border-gray-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <div class="flex items-center space-x-3">
                    <div
                        class="w-10 h-10 bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl flex items-center justify-center">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                        </svg>
                    </div>
                    <span class="text-xl font-bold text-gray-900">Toko Sahroni</span>
                </div>

                <div class="hidden md:flex items-center space-x-8">
                    <a href="/" class="nav-link active text-gray-600 hover:text-blue-600 font-medium">Home</a>
                    <a href="gaji" class="nav-link text-gray-600 hover:text-blue-600 font-medium">Gaji</a>
                    <a href="lembur" class="nav-link text-gray-600 hover:text-blue-600 font-medium">Lembur</a>
                    <a href="pegawai" class="nav-link text-gray-600 hover:text-blue-600 font-medium">Pegawai</a>
                    <a href="golongan" class="nav-link  font-medium">Golongan</a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero-gradient pt-24 pb-20 px-4">
        <div class="max-w-7xl mx-auto">
            <div class="text-center">
                <h1 class="text-5xl lg:text-6xl font-bold text-gray-900 leading-tight mb-6">
                    Employee Management
                    <span class="bg-gradient-to-r from-blue-600 to-blue-800 bg-clip-text text-transparent block">Made
                        Simple</span>
                </h1>
                <p class="text-xl text-gray-600 leading-relaxed max-w-3xl mx-auto mb-8">
                    Streamline your workforce operations with our comprehensive employee management system.
                    Manage salaries, overtime, employee data, and job classifications all in one place.
                </p>

                <div class="flex flex-col sm:flex-row gap-4 justify-center mb-12">
                    <button class="btn-primary px-8 py-4 rounded-xl text-white font-semibold text-lg">
                        Get Started
                    </button>
                    <button
                        class="px-8 py-4 rounded-xl border-2 border-gray-200 text-gray-700 font-semibold text-lg hover:border-blue-200 hover:text-blue-600 transition-all">
                        Learn More
                    </button>
                </div>

                <div class="grid grid-cols-2 md:grid-cols-4 gap-8">
                    <div class="text-center">
                        <div class="text-3xl font-bold text-gray-900">250+</div>
                        <div class="text-sm text-gray-600">Employees Managed</div>
                    </div>
                    <div class="text-center">
                        <div class="text-3xl font-bold text-gray-900">12</div>
                        <div class="text-sm text-gray-600">Departments</div>
                    </div>
                    <div class="text-center">
                        <div class="text-3xl font-bold text-gray-900">99%</div>
                        <div class="text-sm text-gray-600">Accuracy Rate</div>
                    </div>
                    <div class="text-center">
                        <div class="text-3xl font-bold text-gray-900">24/7</div>
                        <div class="text-sm text-gray-600">System Uptime</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Main Content -->
    <main class="py-20 px-4">
        <div class="max-w-7xl mx-auto">
            <div class="text-center mb-16">
                <h2 class="text-4xl font-bold text-gray-900 mb-4">Management Modules</h2>
                <p class="text-xl text-gray-600 max-w-2xl mx-auto">Access all your employee management tools from one
                    central dashboard</p>
            </div>

            <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-8">
                <!-- Gaji Card -->
                <a href="gaji" class="card-hover bg-white rounded-2xl p-8 border border-gray-100 text-center block">
                    <div
                        class="w-16 h-16 bg-gradient-to-br from-green-100 to-green-200 rounded-2xl flex items-center justify-center mx-auto mb-6">
                        <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-900 mb-3">Salary Management</h3>
                    <p class="text-gray-600 text-sm mb-4">Manage employee salaries, deductions, and payment records</p>
                    <div class="text-blue-600 font-medium">Manage Salaries →</div>
                </a>

                <!-- Lembur Card -->
                <a href="lembur" class="card-hover bg-white rounded-2xl p-8 border border-gray-100 text-center block">
                    <div
                        class="w-16 h-16 bg-gradient-to-br from-orange-100 to-orange-200 rounded-2xl flex items-center justify-center mx-auto mb-6">
                        <svg class="w-8 h-8 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-900 mb-3">Overtime Tracking</h3>
                    <p class="text-gray-600 text-sm mb-4">Track and calculate overtime hours and compensation</p>
                    <div class="text-blue-600 font-medium">Track Overtime →</div>
                </a>

                <!-- Pegawai Card -->
                <a href="pegawai" class="card-hover bg-white rounded-2xl p-8 border border-gray-100 text-center block">
                    <div
                        class="w-16 h-16 bg-gradient-to-br from-blue-100 to-blue-200 rounded-2xl flex items-center justify-center mx-auto mb-6">
                        <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-900 mb-3">Employee Directory</h3>
                    <p class="text-gray-600 text-sm mb-4">Maintain comprehensive employee profiles and information</p>
                    <div class="text-blue-600 font-medium">View Employees →</div>
                </a>

                <!-- Golongan Card -->
                <a href="golongan" class="card-hover bg-white rounded-2xl p-8 border border-gray-100 text-center block">
                    <div
                        class="w-16 h-16 bg-gradient-to-br from-purple-100 to-purple-200 rounded-2xl flex items-center justify-center mx-auto mb-6">
                        <svg class="w-8 h-8 text-purple-600" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-900 mb-3">Job Classifications</h3>
                    <p class="text-gray-600 text-sm mb-4">Define salary grades and benefit structures by position</p>
                    <div class="text-blue-600 font-medium">Manage Classifications →</div>
                </a>
            </div>
        </div>
    </main>

    <!-- Features Section -->
    <section class="bg-gray-50 py-20 px-4">
        <div class="max-w-7xl mx-auto">
            <div class="grid lg:grid-cols-2 gap-16 items-center">
                <div>
                    <h2 class="text-4xl font-bold text-gray-900 mb-6">Why Choose Our System?</h2>
                    <div class="space-y-6">
                        <div class="flex items-start space-x-4">
                            <div
                                class="w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center flex-shrink-0 mt-1">
                                <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M5 13l4 4L19 7" />
                                </svg>
                            </div>
                            <div>
                                <h3 class="text-lg font-semibold text-gray-900 mb-2">Automated Calculations</h3>
                                <p class="text-gray-600">Automatically calculate salaries, overtime, and deductions
                                    with precision</p>
                            </div>
                        </div>

                        <div class="flex items-start space-x-4">
                            <div
                                class="w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center flex-shrink-0 mt-1">
                                <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                                </svg>
                            </div>
                            <div>
                                <h3 class="text-lg font-semibold text-gray-900 mb-2">Secure & Reliable</h3>
                                <p class="text-gray-600">Enterprise-grade security to protect sensitive employee data
                                </p>
                            </div>
                        </div>

                        <div class="flex items-start space-x-4">
                            <div
                                class="w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center flex-shrink-0 mt-1">
                                <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M13 10V3L4 14h7v7l9-11h-7z" />
                                </svg>
                            </div>
                            <div>
                                <h3 class="text-lg font-semibold text-gray-900 mb-2">Fast Performance</h3>
                                <p class="text-gray-600">Lightning-fast processing for all your employee management
                                    needs</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="relative">
                    <div class="bg-gradient-to-br from-blue-50 to-blue-100 rounded-3xl p-8">
                        <div class="bg-white rounded-2xl p-8 shadow-xl">
                            <div class="flex items-center justify-between mb-6">
                                <h3 class="text-lg font-semibold text-gray-900">Dashboard Overview</h3>
                                <div class="w-3 h-3 bg-green-400 rounded-full"></div>
                            </div>
                            <div class="space-y-4">
                                <div class="flex justify-between items-center py-2">
                                    <span class="text-gray-600">Total Employees</span>
                                    <span class="font-semibold text-gray-900">247</span>
                                </div>
                                <div class="flex justify-between items-center py-2">
                                    <span class="text-gray-600">Active Payroll</span>
                                    <span class="font-semibold text-green-600">$45,200</span>
                                </div>
                                <div class="flex justify-between items-center py-2">
                                    <span class="text-gray-600">Overtime Hours</span>
                                    <span class="font-semibold text-orange-600">1,247</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-gray-900 text-white py-16 px-4">
        <div class="max-w-7xl mx-auto">
            <div class="grid md:grid-cols-4 gap-8 mb-12">
                <div class="space-y-6">
                    <div class="flex items-center space-x-3">
                        <div
                            class="w-10 h-10 bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl flex items-center justify-center">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                            </svg>
                        </div>
                        <span class="text-xl font-bold">Toko Sahroni</span>
                    </div>
                    <p class="text-gray-400 leading-relaxed">
                        Modern employee management system for efficient workforce operations.
                    </p>
                </div>

                <div>
                    <h4 class="text-lg font-semibold mb-6">Quick Links</h4>
                    <ul class="space-y-4">
                        <li><a href="gaji" class="text-gray-400 hover:text-white transition-colors">Salary
                                Management</a></li>
                        <li><a href="lembur" class="text-gray-400 hover:text-white transition-colors">Overtime
                                Tracking</a></li>
                        <li><a href="pegawai" class="text-gray-400 hover:text-white transition-colors">Employee
                                Directory</a></li>
                        <li><a href="golongan" class="text-gray-400 hover:text-white transition-colors">Job
                                Classifications</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="text-lg font-semibold mb-6">Support</h4>
                    <ul class="space-y-4">
                        <li><a href="#" class="text-gray-400 hover:text-white transition-colors">Help Center</a>
                        </li>
                        <li><a href="#"
                                class="text-gray-400 hover:text-white transition-colors">Documentation</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white transition-colors">Contact Us</a>
                        </li>
                        <li><a href="#" class="text-gray-400 hover:text-white transition-colors">System
                                Status</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="text-lg font-semibold mb-6">Contact Info</h4>
                    <div class="space-y-4 text-gray-400">
                        <div>Email: info@tokosahroni.com</div>
                        <div>Phone: +62 123 456 7890</div>
                        <div>Address: Jakarta, Indonesia</div>
                    </div>
                </div>
            </div>

            <div class="border-t border-gray-800 pt-8 text-center text-gray-400">
                <p>&copy; 2024 Toko Sahroni. All rights reserved.</p>
            </div>
        </div>
    </footer>
</body>

</html>
