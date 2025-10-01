  <header class="bg-white shadow-sm border-b border-gray-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <!-- Logo/App Name -->
                <div class="flex items-center">
                   <img src="{{ asset('images/icon_pengeluaran.png') }}" 
                         alt="Logo" 
                        class="h-10 w-10 object-contain">
                </div>
                <!-- User Menu -->
                <div class="relative">
                    <!-- User Button -->
                    <button 
                        id="userMenuButton"
                        class="flex items-center text-gray-500 hover:text-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 rounded-full p-2 transition-colors duration-200"
                        onclick="toggleDropdown()"
                    >
                        <!-- User Icon -->
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                  d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z">
                            </path>
                        </svg>
                    </button>

                    <!-- Dropdown Menu -->
                    <div 
                        id="userDropdown"
                        class="absolute right-0 mt-2 w-48 bg-white rounded-md shadow-lg ring-1 ring-black ring-opacity-5 transform opacity-0 scale-95 transition-all duration-200 ease-out origin-top-right hidden"
                    >
                        <div class="py-1" role="menu">
                            <!-- Profile Option -->
                            <a href="#" 
                               class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 transition-colors duration-150"
                               role="menuitem">
                                <div class="flex items-center">
                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                              d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z">
                                        </path>
                                    </svg>
                                    Profile
                                </div>
                            </a>
                            
                            <!-- Settings Option -->
                            <a href="#" 
                               class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 transition-colors duration-150"
                               role="menuitem">
                                <div class="flex items-center">
                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                              d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z">
                                        </path>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                              d="M15 12a3 3 0 11-6 0 3 3 0 016 0z">
                                        </path>
                                    </svg>
                                    Settings
                                </div>
                            </a>

                            <!-- Divider -->
                            <div class="border-t border-gray-100 my-1"></div>

                            <!-- Logout Option -->
                            <a href="#" 
                               class="block px-4 py-2 text-sm text-red-600 hover:bg-red-50 transition-colors duration-150"
                               role="menuitem"
                               onclick="logout()">
                                <div class="flex items-center">
                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                              d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1">
                                        </path>
                                    </svg>
                                    Logout
                                </div>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>

     <script>
        let dropdownOpen = false;

        function toggleDropdown() {
            const dropdown = document.getElementById('userDropdown');
            const button = document.getElementById('userMenuButton');
            
            if (dropdownOpen) {
                // Close dropdown
                dropdown.classList.add('opacity-0', 'scale-95', 'hidden');
                dropdown.classList.remove('opacity-100', 'scale-100');
                dropdownOpen = false;
            } else {
                // Position dropdown to avoid screen edge cutoff
                const rect = button.getBoundingClientRect();
                const dropdownWidth = 192; // w-48 = 192px
                const viewportWidth = window.innerWidth;
                
                // Check if dropdown would be cut off on the right
                if (rect.right < dropdownWidth) {
                    // Position dropdown to the left of the button
                    dropdown.style.right = 'auto';
                    dropdown.style.left = '0';
                    dropdown.classList.remove('origin-top-right');
                    dropdown.classList.add('origin-top-left');
                } else if ((rect.right - dropdownWidth) < 0) {
                    // Center the dropdown if there's not enough space on either side
                    dropdown.style.right = '0';
                    dropdown.style.left = 'auto';
                    dropdown.classList.remove('origin-top-left');
                    dropdown.classList.add('origin-top-right');
                } else {
                    // Default position (right aligned)
                    dropdown.style.right = '0';
                    dropdown.style.left = 'auto';
                    dropdown.classList.remove('origin-top-left');
                    dropdown.classList.add('origin-top-right');
                }
                
                // Open dropdown
                dropdown.classList.remove('hidden');
                setTimeout(() => {
                    dropdown.classList.remove('opacity-0', 'scale-95');
                    dropdown.classList.add('opacity-100', 'scale-100');
                }, 10);
                dropdownOpen = true;
            }
        }

        function logout() {
    if (confirm('Apakah Anda yakin ingin logout?')) {
        // Buat form secara dinamis untuk logout POST request
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = '{{ route("logout") }}';
        
        // Tambahkan CSRF token
        const csrfToken = document.createElement('input');
        csrfToken.type = 'hidden';
        csrfToken.name = '_token';
        csrfToken.value = '{{ csrf_token() }}';
        form.appendChild(csrfToken);
        
        // Tambahkan form ke body dan submit
        document.body.appendChild(form);
        form.submit();
    }
}

        // Close dropdown when clicking outside
        document.addEventListener('click', function(event) {
            const userButton = document.getElementById('userMenuButton');
            const dropdown = document.getElementById('userDropdown');
            
            if (!userButton.contains(event.target) && !dropdown.contains(event.target) && dropdownOpen) {
                toggleDropdown();
            }
        });

        // Close dropdown when pressing Escape key
        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape' && dropdownOpen) {
                toggleDropdown();
            }
        });
    </script>