<!-- resources/views/dashboard/index.blade.php -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Laravel App</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap');
        
        * {
            font-family: 'Inter', sans-serif;
        }
        
        /* Custom gradient animations */
        @keyframes gradientShift {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }
        
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
        }
        
        @keyframes pulse-slow {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.7; }
        }
        
        @keyframes slideInUp {
            from {
                transform: translateY(30px);
                opacity: 0;
            }
            to {
                transform: translateY(0);
                opacity: 1;
            }
        }
        
        @keyframes slideInLeft {
            from {
                transform: translateX(-30px);
                opacity: 0;
            }
            to {
                transform: translateX(0);
                opacity: 1;
            }
        }
        
        @keyframes slideInRight {
            from {
                transform: translateX(30px);
                opacity: 0;
            }
            to {
                transform: translateX(0);
                opacity: 1;
            }
        }
        
        .gradient-bg {
            background: linear-gradient(-45deg, #667eea, #764ba2, #f093fb, #f5576c, #4facfe, #00f2fe);
            background-size: 400% 400%;
            animation: gradientShift 8s ease infinite;
        }
        
        .glass-effect {
            backdrop-filter: blur(16px);
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        
        .card-hover {
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }
        
        .card-hover:hover {
            transform: translateY(-8px) scale(1.02);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
        }
        
        .float-animation {
            animation: float 6s ease-in-out infinite;
        }
        
        .pulse-animation {
            animation: pulse-slow 3s ease-in-out infinite;
        }
        
        .slide-up {
            animation: slideInUp 0.6s ease-out forwards;
        }
        
        .slide-left {
            animation: slideInLeft 0.6s ease-out forwards;
        }
        
        .slide-right {
            animation: slideInRight 0.6s ease-out forwards;
        }
        
        .nav-item {
            position: relative;
            overflow: hidden;
        }
        
        .nav-item::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: left 0.5s;
        }
        
        .nav-item:hover::before {
            left: 100%;
        }
        
        .stat-card {
            position: relative;
            overflow: hidden;
        }
        
        .stat-card::before {
            content: '';
            position: absolute;
            top: -2px;
            left: -2px;
            right: -2px;
            bottom: -2px;
            background: linear-gradient(45deg, #667eea, #764ba2, #f093fb, #f5576c);
            background-size: 400% 400%;
            animation: gradientShift 4s ease infinite;
            border-radius: inherit;
            z-index: -1;
            opacity: 0;
            transition: opacity 0.3s ease;
        }
        
        .stat-card:hover::before {
            opacity: 1;
        }
        
        .activity-item {
            opacity: 0;
            transform: translateX(-30px);
            animation: slideInLeft 0.6s ease-out forwards;
        }
        
        .activity-item:nth-child(1) { animation-delay: 0.1s; }
        .activity-item:nth-child(2) { animation-delay: 0.2s; }
        .activity-item:nth-child(3) { animation-delay: 0.3s; }
        
        .notification-pulse {
            animation: pulse-slow 2s ease-in-out infinite;
        }
        
        /* Custom scrollbar */
        ::-webkit-scrollbar {
            width: 6px;
        }
        
        ::-webkit-scrollbar-track {
            background: #f1f5f9;
        }
        
        ::-webkit-scrollbar-thumb {
            background: linear-gradient(180deg, #667eea, #764ba2);
            border-radius: 3px;
        }
        
        .chart-container {
            position: relative;
            opacity: 0;
            animation: slideInUp 0.8s ease-out 0.5s forwards;
        }
    </style>
</head>
<body class="bg-gradient-to-br from-slate-50 via-purple-50 to-pink-50 min-h-screen">
    <!-- Animated background particles -->
    <div class="fixed inset-0 overflow-hidden pointer-events-none">
        <div class="absolute -top-40 -right-40 w-80 h-80 bg-gradient-to-r from-purple-400 to-pink-400 rounded-full mix-blend-multiply filter blur-xl opacity-20 float-animation"></div>
        <div class="absolute -bottom-40 -left-40 w-80 h-80 bg-gradient-to-r from-blue-400 to-indigo-400 rounded-full mix-blend-multiply filter blur-xl opacity-20 float-animation" style="animation-delay: -2s;"></div>
        <div class="absolute top-40 left-1/2 w-80 h-80 bg-gradient-to-r from-pink-400 to-purple-400 rounded-full mix-blend-multiply filter blur-xl opacity-20 float-animation" style="animation-delay: -4s;"></div>
    </div>

    <!-- Sidebar -->
    <div id="sidebar" class="fixed inset-y-0 left-0 z-50 w-64 glass-effect backdrop-blur-xl shadow-2xl transform -translate-x-full lg:translate-x-0 transition-all duration-500 ease-in-out">
        <!-- Logo -->
        <div class="flex items-center justify-center h-16 gradient-bg relative overflow-hidden">
            <div class="absolute inset-0 bg-black/10"></div>
            <div class="flex items-center relative z-10">
                <div class="w-10 h-10 bg-white/20 rounded-xl flex items-center justify-center mr-3 backdrop-blur-sm pulse-animation">
                    <i class="fas fa-chart-line text-white text-lg"></i>
                </div>
                <h1 class="text-white text-xl font-bold tracking-wider">Laravel App</h1>
            </div>
        </div>

        <!-- Navigation -->
        <nav class="mt-8 px-4">
            <div class="space-y-3">
                <a href="{{ route('dashboard') }}" class="nav-item flex items-center px-4 py-4 text-white bg-gradient-to-r from-purple-500/20 to-pink-500/20 rounded-xl border border-white/20 backdrop-blur-sm transform hover:scale-105 transition-all duration-300">
                    <i class="fas fa-home mr-3 text-purple-300"></i>
                    <span class="font-medium">Dashboard</span>
                </a>
                <a href="#" class="nav-item flex items-center px-4 py-4 text-gray-300 hover:text-white hover:bg-white/10 rounded-xl transition-all duration-300 transform hover:scale-105">
                    <i class="fas fa-users mr-3"></i>
                    <span>Users</span>
                </a>
                <a href="#" class="nav-item flex items-center px-4 py-4 text-gray-300 hover:text-white hover:bg-white/10 rounded-xl transition-all duration-300 transform hover:scale-105">
                    <i class="fas fa-shopping-cart mr-3"></i>
                    <span>Orders</span>
                </a>
                <a href="#" class="nav-item flex items-center px-4 py-4 text-gray-300 hover:text-white hover:bg-white/10 rounded-xl transition-all duration-300 transform hover:scale-105">
                    <i class="fas fa-chart-bar mr-3"></i>
                    <span>Analytics</span>
                </a>
                <a href="#" class="nav-item flex items-center px-4 py-4 text-gray-300 hover:text-white hover:bg-white/10 rounded-xl transition-all duration-300 transform hover:scale-105">
                    <i class="fas fa-cog mr-3"></i>
                    <span>Settings</span>
                </a>
            </div>
        </nav>
    </div>

    <!-- Mobile Sidebar Overlay -->
    <div id="sidebar-overlay" class="fixed inset-0 bg-black/50 backdrop-blur-sm z-40 hidden lg:hidden transition-all duration-300"></div>

    <!-- Main Content -->
    <div class="lg:ml-64">
        <!-- Top Navigation -->
        <header class="glass-effect backdrop-blur-xl border-b border-white/20 sticky top-0 z-30">
            <div class="flex items-center justify-between px-6 py-4">
                <div class="flex items-center slide-left">
                    <button id="sidebar-toggle" class="lg:hidden text-gray-600 hover:text-purple-600 focus:outline-none mr-4 transform hover:scale-110 transition-all duration-300">
                        <i class="fas fa-bars text-xl"></i>
                    </button>
                    <h2 class="text-3xl font-bold bg-gradient-to-r from-purple-600 to-pink-600 bg-clip-text text-transparent">Dashboard</h2>
                </div>

                <div class="flex items-center space-x-6 slide-right">
                    <!-- Notifications -->
                    <button class="relative text-gray-600 hover:text-purple-600 focus:outline-none transform hover:scale-110 transition-all duration-300">
                        <i class="fas fa-bell text-xl"></i>
                        <span class="absolute -top-2 -right-2 h-5 w-5 bg-gradient-to-r from-pink-500 to-red-500 text-white rounded-full text-xs flex items-center justify-center notification-pulse">3</span>
                    </button>

                    <!-- User Menu -->
                    <div class="relative" x-data="{ open: false }">
                        <button @click="open = !open" class="flex items-center text-sm text-gray-700 hover:text-purple-600 focus:outline-none transform hover:scale-105 transition-all duration-300">
                            <div class="h-10 w-10 rounded-full bg-gradient-to-r from-purple-500 to-pink-500 flex items-center justify-center mr-3 shadow-lg">
                                <span class="text-white font-bold">{{ substr(Auth::user()->name, 0, 1) }}</span>
                            </div>
                            <span class="font-medium">{{ Auth::user()->name }}</span>
                            <i class="fas fa-chevron-down ml-2 text-xs transform transition-transform" :class="{ 'rotate-180': open }"></i>
                        </button>

                        <div x-show="open" @click.away="open = false" 
                             x-transition:enter="transition ease-out duration-300" 
                             x-transition:enter-start="opacity-0 scale-95 translate-y-2" 
                             x-transition:enter-end="opacity-100 scale-100 translate-y-0" 
                             x-transition:leave="transition ease-in duration-200" 
                             x-transition:leave-start="opacity-100 scale-100 translate-y-0" 
                             x-transition:leave-end="opacity-0 scale-95 translate-y-2" 
                             class="absolute right-0 mt-2 w-56 glass-effect backdrop-blur-xl rounded-2xl shadow-2xl py-2 z-50 border border-white/20">
                            <a href="#" class="flex items-center px-4 py-3 text-sm text-gray-700 hover:bg-white/10 hover:text-purple-600 transition-all duration-200">
                                <i class="fas fa-user mr-3"></i>Profile
                            </a>
                            <a href="#" class="flex items-center px-4 py-3 text-sm text-gray-700 hover:bg-white/10 hover:text-purple-600 transition-all duration-200">
                                <i class="fas fa-cog mr-3"></i>Settings
                            </a>
                            <hr class="my-2 border-white/20">
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="flex items-center w-full text-left px-4 py-3 text-sm text-gray-700 hover:bg-red-50 hover:text-red-600 transition-all duration-200">
                                    <i class="fas fa-sign-out-alt mr-3"></i>Logout
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </header>

        <!-- Dashboard Content -->
        <main class="p-6">
            <!-- Welcome Message -->
            <div class="mb-12 slide-up">
                <h1 class="text-4xl font-bold bg-gradient-to-r from-purple-600 via-pink-600 to-blue-600 bg-clip-text text-transparent mb-2">
                    Welcome back, {{ Auth::user()->name }}!
                </h1>
                <p class="text-gray-600 text-lg">Here's what's happening with your application today.</p>
            </div>

            <!-- Stats Cards -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8 mb-12">
                <div class="stat-card glass-effect backdrop-blur-xl rounded-2xl shadow-xl p-6 border border-white/20 card-hover slide-up" style="animation-delay: 0.1s;">
                    <div class="flex items-center justify-between mb-4">
                        <div>
                            <p class="text-gray-500 text-sm font-medium mb-1">Total Users</p>
                            <p class="text-3xl font-bold bg-gradient-to-r from-blue-600 to-purple-600 bg-clip-text text-transparent">{{ $stats['total_users'] ?? '1,234' }}</p>
                        </div>
                        <div class="w-16 h-16 bg-gradient-to-r from-blue-500 to-purple-600 rounded-2xl flex items-center justify-center shadow-lg float-animation">
                            <i class="fas fa-users text-white text-xl"></i>
                        </div>
                    </div>
                    <div class="flex items-center">
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                            <i class="fas fa-arrow-up mr-1"></i>
                            +12%
                        </span>
                        <span class="text-gray-500 text-sm ml-2">from last month</span>
                    </div>
                </div>

                <div class="stat-card glass-effect backdrop-blur-xl rounded-2xl shadow-xl p-6 border border-white/20 card-hover slide-up" style="animation-delay: 0.2s;">
                    <div class="flex items-center justify-between mb-4">
                        <div>
                            <p class="text-gray-500 text-sm font-medium mb-1">Active Users</p>
                            <p class="text-3xl font-bold bg-gradient-to-r from-green-600 to-blue-600 bg-clip-text text-transparent">{{ $stats['active_users'] ?? '856' }}</p>
                        </div>
                        <div class="w-16 h-16 bg-gradient-to-r from-green-500 to-blue-500 rounded-2xl flex items-center justify-center shadow-lg float-animation" style="animation-delay: -2s;">
                            <i class="fas fa-user-check text-white text-xl"></i>
                        </div>
                    </div>
                    <div class="flex items-center">
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                            <i class="fas fa-arrow-up mr-1"></i>
                            +8%
                        </span>
                        <span class="text-gray-500 text-sm ml-2">from last month</span>
                    </div>
                </div>

                <div class="stat-card glass-effect backdrop-blur-xl rounded-2xl shadow-xl p-6 border border-white/20 card-hover slide-up" style="animation-delay: 0.3s;">
                    <div class="flex items-center justify-between mb-4">
                        <div>
                            <p class="text-gray-500 text-sm font-medium mb-1">New Today</p>
                            <p class="text-3xl font-bold bg-gradient-to-r from-purple-600 to-pink-600 bg-clip-text text-transparent">{{ $stats['new_users_today'] ?? '42' }}</p>
                        </div>
                        <div class="w-16 h-16 bg-gradient-to-r from-purple-500 to-pink-500 rounded-2xl flex items-center justify-center shadow-lg float-animation" style="animation-delay: -4s;">
                            <i class="fas fa-user-plus text-white text-xl"></i>
                        </div>
                    </div>
                    <div class="flex items-center">
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                            <i class="fas fa-plus mr-1"></i>
                            +3
                        </span>
                        <span class="text-gray-500 text-sm ml-2">from yesterday</span>
                    </div>
                </div>

                <div class="stat-card glass-effect backdrop-blur-xl rounded-2xl shadow-xl p-6 border border-white/20 card-hover slide-up" style="animation-delay: 0.4s;">
                    <div class="flex items-center justify-between mb-4">
                        <div>
                            <p class="text-gray-500 text-sm font-medium mb-1">Revenue</p>
                            <p class="text-2xl font-bold bg-gradient-to-r from-orange-600 to-pink-600 bg-clip-text text-transparent">{{ $stats['total_revenue'] ?? 'Rp 125M' }}</p>
                        </div>
                        <div class="w-16 h-16 bg-gradient-to-r from-orange-500 to-pink-500 rounded-2xl flex items-center justify-center shadow-lg float-animation" style="animation-delay: -6s;">
                            <i class="fas fa-dollar-sign text-white text-xl"></i>
                        </div>
                    </div>
                    <div class="flex items-center">
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                            <i class="fas fa-arrow-up mr-1"></i>
                            +15%
                        </span>
                        <span class="text-gray-500 text-sm ml-2">from last month</span>
                    </div>
                </div>
            </div>

            <!-- Charts Section -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-12">
                <!-- User Growth Chart -->
                <div class="chart-container glass-effect backdrop-blur-xl rounded-2xl shadow-xl p-8 border border-white/20 card-hover">
                    <div class="flex items-center justify-between mb-6">
                        <h3 class="text-xl font-bold bg-gradient-to-r from-purple-600 to-blue-600 bg-clip-text text-transparent">User Growth</h3>
                        <div class="flex items-center space-x-2">
                            <div class="w-3 h-3 bg-gradient-to-r from-blue-500 to-purple-500 rounded-full pulse-animation"></div>
                            <span class="text-sm text-gray-500">Live</span>
                        </div>
                    </div>
                    <canvas id="userGrowthChart" class="max-h-64"></canvas>
                </div>

                <!-- Revenue Chart -->
                <div class="chart-container glass-effect backdrop-blur-xl rounded-2xl shadow-xl p-8 border border-white/20 card-hover" style="animation-delay: 0.1s;">
                    <div class="flex items-center justify-between mb-6">
                        <h3 class="text-xl font-bold bg-gradient-to-r from-green-600 to-blue-600 bg-clip-text text-transparent">Monthly Revenue</h3>
                        <div class="flex items-center space-x-2">
                            <div class="w-3 h-3 bg-gradient-to-r from-green-500 to-blue-500 rounded-full pulse-animation"></div>
                            <span class="text-sm text-gray-500">Updated</span>
                        </div>
                    </div>
                    <canvas id="revenueChart" class="max-h-64"></canvas>
                </div>
            </div>

            <!-- Recent Activity -->
            <div class="glass-effect backdrop-blur-xl rounded-2xl shadow-xl p-8 border border-white/20 slide-up" style="animation-delay: 0.6s;">
                <h3 class="text-xl font-bold bg-gradient-to-r from-purple-600 to-pink-600 bg-clip-text text-transparent mb-6">Recent Activity</h3>
                <div class="space-y-4">
                    <div class="activity-item flex items-center space-x-4 p-4 glass-effect rounded-xl border border-white/10 hover:bg-white/10 transition-all duration-300">
                        <div class="w-12 h-12 bg-gradient-to-r from-blue-500 to-purple-500 rounded-xl flex items-center justify-center shadow-lg">
                            <i class="fas fa-user-plus text-white"></i>
                        </div>
                        <div class="flex-1">
                            <p class="text-sm font-semibold text-gray-800">New user registered</p>
                            <p class="text-sm text-gray-600">John Doe joined the platform</p>
                        </div>
                        <span class="text-sm text-gray-500 bg-gray-100 px-3 py-1 rounded-full">2 min ago</span>
                    </div>

                    <div class="activity-item flex items-center space-x-4 p-4 glass-effect rounded-xl border border-white/10 hover:bg-white/10 transition-all duration-300">
                        <div class="w-12 h-12 bg-gradient-to-r from-green-500 to-blue-500 rounded-xl flex items-center justify-center shadow-lg">
                            <i class="fas fa-shopping-cart text-white"></i>
                        </div>
                        <div class="flex-1">
                            <p class="text-sm font-semibold text-gray-800">New order received</p>
                            <p class="text-sm text-gray-600">Order #1234 from Jane Smith</p>
                        </div>
                        <span class="text-sm text-gray-500 bg-gray-100 px-3 py-1 rounded-full">5 min ago</span>
                    </div>

                    <div class="activity-item flex items-center space-x-4 p-4 glass-effect rounded-xl border border-white/10 hover:bg-white/10 transition-all duration-300">
                        <div class="w-12 h-12 bg-gradient-to-r from-yellow-500 to-orange-500 rounded-xl flex items-center justify-center shadow-lg">
                            <i class="fas fa-exclamation-triangle text-white"></i>
                        </div>
                        <div class="flex-1">
                            <p class="text-sm font-semibold text-gray-800">System maintenance</p>
                            <p class="text-sm text-gray-600">Scheduled maintenance completed</p>
                        </div>
                        <span class="text-sm text-gray-500 bg-gray-100 px-3 py-1 rounded-full">1 hour ago</span>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <!-- Scripts -->
    <script src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    <script>
        // Mobile Sidebar Toggle with enhanced animations
        document.getElementById('sidebar-toggle').addEventListener('click', function() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('sidebar-overlay');
            
            sidebar.classList.toggle('-translate-x-full');
            overlay.classList.toggle('hidden');
            
            // Add bounce effect
            this.style.transform = 'scale(0.9)';
            setTimeout(() => {
                this.style.transform = 'scale(1)';
            }, 100);
        });

        document.getElementById('sidebar-overlay').addEventListener('click', function() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('sidebar-overlay');
            
            sidebar.classList.add('-translate-x-full');
            overlay.classList.add('hidden');
        });

        // Charts with enhanced styling
        document.addEventListener('DOMContentLoaded', function() {
            // User Growth Chart
            const userCtx = document.getElementById('userGrowthChart').getContext('2d');
            const userGradient = userCtx.createLinearGradient(0, 0, 0, 400);
            userGradient.addColorStop(0, 'rgba(102, 126, 234, 0.8)');
            userGradient.addColorStop(0.5, 'rgba(118, 75, 162, 0.4)');
            userGradient.addColorStop(1, 'rgba(240, 147, 251, 0.1)');

            new Chart(userCtx, {
                type: 'line',
                data: {
                    labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
                    datasets: [{
                        label: 'Users',
                        data: [12, 19, 15, 25, 22, 30],
                        borderColor: '#667eea',
                        backgroundColor: userGradient,
                        tension: 0.4,
                        fill: true,
                        borderWidth: 3,
                        pointBackgroundColor: '#667eea',
                        pointBorderColor: '#fff',
                        pointBorderWidth: 3,
                        pointRadius: 6,
                        pointHoverRadius: 8
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false }
                    },
                    scales: {
                        x: {
                            grid: { display: false },
                            ticks: { color: '#6b7280' }
                        },
                        y: {
                            beginAtZero: true,
                            grid: { color: 'rgba(107, 114, 128, 0.1)' },
                            ticks: { color: '#6b7280' }
                        }
                    },
                    interaction: {
                        intersect: false,
                        mode: 'index'
                    }
                }
            });

            // Revenue Chart
            const revenueCtx = document.getElementById('revenueChart').getContext('2d');
            const revenueGradient = revenueCtx.createLinearGradient(0, 0, 0, 400);
            revenueGradient.addColorStop(0, 'rgba(34, 197, 94, 0.8)');
            revenueGradient.addColorStop(1, 'rgba(59, 130, 246, 0.2)');

            new Chart(revenueCtx, {
                type: 'bar',
                data: {
                    labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
                    datasets: [{
                        label: 'Revenue',
                        data: [15000000, 25000000, 18000000, 32000000, 28000000, 35000000],
                        backgroundColor: revenueGradient,
                        borderColor: '#22c55e',
                        borderWidth: 2,
                        borderRadius: 8,
                        borderSkipped: false,
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false }
                    },
                    scales: {
                        x: {
                            grid: { display: false },
                            ticks: { color: '#6b7280' }
                        },
                        y: {
                            beginAtZero: true,
                            grid: { color: 'rgba(107, 114, 128, 0.1)' },
                            ticks: {
                                color: '#6b7280',
                                callback: function(value) {
                                    return 'Rp ' + (value / 1000000) + 'M';
                                }
                            }
                        }
                    },
                    interaction: {
                        intersect: false,
                        mode: 'index'
                    }
                }
            });
        });

        // Add smooth scroll behavior
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                document.querySelector(this.getAttribute('href')).scrollIntoView({
                    behavior: 'smooth'
                });
            });
        });

        // Add loading animation for stats
        function animateNumbers() {
            const stats = document.querySelectorAll('.stat-card .text-3xl, .stat-card .text-2xl');
            stats.forEach(stat => {
                const finalNumber = stat.textContent.match(/\d+/);
                if (finalNumber) {
                    const target = parseInt(finalNumber[0]);
                    let current = 0;
                    const increment = target / 50;
                    const timer = setInterval(() => {
                        current += increment;
                        if (current >= target) {
                            current = target;
                            clearInterval(timer);
                        }
                        stat.textContent = stat.textContent.replace(/\d+/, Math.floor(current));
                    }, 40);
                }
            });
        }

        // Trigger number animation on page load
        setTimeout(animateNumbers, 1000);

        // Add parallax effect to background particles
        window.addEventListener('mousemove', (e) => {
            const particles = document.querySelectorAll('.float-animation');
            const x = e.clientX / window.innerWidth;
            const y = e.clientY / window.innerHeight;
            
            particles.forEach((particle, index) => {
                const speed = (index + 1) * 0.02;
                const xMove = (x - 0.5) * speed * 100;
                const yMove = (y - 0.5) * speed * 100;
                particle.style.transform = `translate(${xMove}px, ${yMove}px)`;
            });
        });

        // Add click ripple effect
        function createRipple(event) {
            const button = event.currentTarget;
            const circle = document.createElement("span");
            const diameter = Math.max(button.clientWidth, button.clientHeight);
            const radius = diameter / 2;

            circle.style.width = circle.style.height = `${diameter}px`;
            circle.style.left = `${event.clientX - button.offsetLeft - radius}px`;
            circle.style.top = `${event.clientY - button.offsetTop - radius}px`;
            circle.classList.add("ripple");

            const ripple = button.getElementsByClassName("ripple")[0];
            if (ripple) {
                ripple.remove();
            }

            button.appendChild(circle);
        }

        // Add ripple effect to clickable elements
        document.querySelectorAll('.nav-item, .card-hover, button').forEach(element => {
            element.addEventListener('click', createRipple);
        });

        // Add CSS for ripple effect
        const style = document.createElement('style');
        style.textContent = `
            .ripple {
                position: absolute;
                border-radius: 50%;
                background-color: rgba(255, 255, 255, 0.6);
                transform: scale(0);
                animation: ripple 600ms linear;
                pointer-events: none;
            }

            @keyframes ripple {
                to {
                    transform: scale(4);
                    opacity: 0;
                }
            }
        `;
        document.head.appendChild(style);

        // Add intersection observer for scroll animations
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0)';
                }
            });
        }, observerOptions);

        // Observe elements for scroll animations
        document.querySelectorAll('.chart-container, .activity-item').forEach(el => {
            el.style.opacity = '0';
            el.style.transform = 'translateY(20px)';
            el.style.transition = 'all 0.6s ease-out';
            observer.observe(el);
        });

        // Add dynamic time updates
        function updateTime() {
            const now = new Date();
            const timeString = now.toLocaleTimeString('id-ID', { 
                hour: '2-digit', 
                minute: '2-digit',
                second: '2-digit'
            });
            
            // Update any time displays if they exist
            const timeElements = document.querySelectorAll('.current-time');
            timeElements.forEach(el => {
                el.textContent = timeString;
            });
        }

        // Update time every second
        setInterval(updateTime, 1000);
        updateTime(); // Initial call

        // Add keyboard navigation
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                const sidebar = document.getElementById('sidebar');
                const overlay = document.getElementById('sidebar-overlay');
                
                if (!sidebar.classList.contains('-translate-x-full')) {
                    sidebar.classList.add('-translate-x-full');
                    overlay.classList.add('hidden');
                }
            }
        });

        // Add performance monitoring
        window.addEventListener('load', () => {
            const loadTime = performance.now();
            console.log(`Dashboard loaded in ${loadTime.toFixed(2)}ms`);
            
            // Add subtle loading complete animation
            document.body.style.opacity = '0';
            document.body.style.transition = 'opacity 0.5s ease-in-out';
            setTimeout(() => {
                document.body.style.opacity = '1';
            }, 100);
        });
    </script>
</body>
</html>