<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Admin Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-gray-50">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 grid grid-cols-1 lg:grid-cols-2 gap-8">

                    <!-- Left Side: Welcome & Info -->
                    <div class="flex flex-col justify-center space-y-6">
                        <div>
                            <h1 class="text-3xl font-bold text-orange-600 mb-4">
                                Welcome To KasirSystem <span class="text-blue-700">{{ Auth::user()->name ?? 'UserName' }}!</span>
                            </h1>
                            <p class="text-gray-700 mb-6">
                                Kamu Login Sebagai Admin!!<br>
                                Klik icon dibawah ini untuk memulai
                            </p>
                            <a 
                               class="inline-block px-6 py-3 bg-gray-800 text-white rounded-full hover:bg-gray-700 transition duration-300 font-medium">
                                Order Now
                            </a>
                        </div>

                        <!-- Rating Section -->
                        <div class="mt-8 flex items-center space-x-2">
                            <div class="flex text-yellow-400">
                                @for ($i = 0; $i < 5; $i++)
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M12 2l3.09 6.26L22 9.27l-5 4.87-.69 6.9L12 19.5l-4.31 1.64-.69-6.9-5-4.87 6.91-1.01L12 2z"/>
                                    </svg>
                                @endfor
                            </div>
                            <div class="ml-2 text-sm text-gray-600">
                                <div>5 star rating</div>
                                <div>based on 1788 reviews</div>
                            </div>
                        </div>
                    </div>

                    <!-- Right Side: Illustration -->
                    <div class="relative flex justify-center items-center">
                        <!-- Fast Food Illustration -->
                        <div class="relative w-full max-w-md">
                            <!-- Main food collage -->
                            <div class="absolute inset-0 flex flex-wrap justify-center items-center gap-4">
                                <!-- Pizza -->
                                <div class="transform rotate-12 animate-bounce-slow">
                                    <img src="https://via.placeholder.com/80/FFD700/000000?text=Pizza" alt="Pizza" class="w-16 h-16 rounded-full object-cover">
                                </div>
                                <!-- Burger -->
                                <div class="transform -rotate-6 animate-bounce-slow">
                                    <img src="https://via.placeholder.com/80/FF6347/FFFFFF?text=Burger" alt="Burger" class="w-16 h-16 rounded-full object-cover">
                                </div>
                                <!-- Fries -->
                                <div class="transform rotate-15 animate-bounce-slow">
                                    <img src="https://via.placeholder.com/80/FFA500/FFFFFF?text=Fries" alt="Fries" class="w-16 h-16 rounded-full object-cover">
                                </div>
                                <!-- Drink -->
                                <div class="transform -rotate-12 animate-bounce-slow">
                                    <img src="https://via.placeholder.com/80/00CED1/FFFFFF?text=Drink" alt="Drink" class="w-16 h-16 rounded-full object-cover">
                                </div>
                                <!-- Donut -->
                                <div class="transform rotate-3 animate-bounce-slow">
                                    <img src="https://via.placeholder.com/80/DEB887/000000?text=Donut" alt="Donut" class="w-16 h-16 rounded-full object-cover">
                                </div>
                                <!-- Tacos -->
                                <div class="transform -rotate-3 animate-bounce-slow">
                                    <img src="https://via.placeholder.com/80/FF8C00/FFFFFF?text=Tacos" alt="Tacos" class="w-16 h-16 rounded-full object-cover">
                                </div>
                                <!-- Sushi -->
                                <div class="transform rotate-6 animate-bounce-slow">
                                    <img src="https://via.placeholder.com/80/008000/FFFFFF?text=Sushi" alt="Sushi" class="w-16 h-16 rounded-full object-cover">
                                </div>
                                <!-- Ice Cream -->
                                <div class="transform -rotate-6 animate-bounce-slow">
                                    <img src="https://via.placeholder.com/80/FFEBCD/000000?text=IceCream" alt="Ice Cream" class="w-16 h-16 rounded-full object-cover">
                                </div>
                            </div>

                            <!-- Shopping Bag -->
                            <div class="absolute bottom-0 left-1/2 transform -translate-x-1/2 translate-y-1/2">
                                <div class="bg-amber-100 p-4 rounded-lg shadow-lg">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-20 w-20 text-amber-800" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M12 13a2 2 0 100-4 2 2 0 000 4z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 13a6 6 0 00-6-6H6a6 6 0 00-6 6v4a6 6 0 006 6h6a6 6 0 006-6v-4z" />
                                    </svg>
                                </div>
                            </div>

                            <!-- Fast Food Badge -->
                            <div class="absolute top-10 left-10">
                                <div class="bg-red-500 text-white px-4 py-2 rounded-full text-xl font-bold transform -rotate-12 shadow-lg">
                                    Fast Food
                                </div>
                            </div>

                            <!-- Best in Town Badge -->
                            <div class="absolute top-10 right-10">
                                <div class="bg-green-500 text-white px-4 py-2 rounded-full text-xl font-bold transform rotate-12 shadow-lg">
                                    Best in Town
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>

    <!-- Add custom CSS for animation -->
    <style>
        @keyframes bounce-slow {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
        }
        .animate-bounce-slow {
            animation: bounce-slow 3s ease-in-out infinite;
        }
    </style>
</x-app-layout>