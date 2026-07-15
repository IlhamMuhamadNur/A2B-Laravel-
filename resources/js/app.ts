// PMR Competition 2026 Interactive Script

document.addEventListener('DOMContentLoaded', () => {
    // -------------------------------------------------------------
    // Mobile Menu Toggle
    // -------------------------------------------------------------
    const mobileMenuButton = document.getElementById('mobile-menu-btn');
    const mobileMenu = document.getElementById('mobile-menu');
    
    if (mobileMenuButton && mobileMenu) {
        mobileMenuButton.addEventListener('click', () => {
            const isHidden = mobileMenu.classList.contains('hidden');
            if (isHidden) {
                mobileMenu.classList.remove('hidden');
                mobileMenu.classList.add('block');
            } else {
                mobileMenu.classList.remove('block');
                mobileMenu.classList.add('hidden');
            }
        });
    }

    // Close mobile menu when a link is clicked
    const mobileLinks = document.querySelectorAll('#mobile-menu a');
    mobileLinks.forEach(link => {
        link.addEventListener('click', () => {
            if (mobileMenu) {
                mobileMenu.classList.remove('block');
                mobileMenu.classList.add('hidden');
            }
        });
    });

    // -------------------------------------------------------------
    // Scrollspy Logic
    // -------------------------------------------------------------
    const sections = ['home', 'about', 'competition', 'schedule', 'awards', 'faq', 'contact'];
    const navLinks = document.querySelectorAll('nav a[href^="#"]');
    const mobileNavLinks = document.querySelectorAll('#mobile-menu a[href^="#"]');

    function handleScroll() {
        let currentSection = 'home';
        const scrollPosition = window.scrollY + 160;

        for (const section of sections) {
            const el = document.getElementById(section);
            if (el) {
                const top = el.offsetTop;
                const height = el.offsetHeight;
                if (scrollPosition >= top && scrollPosition < top + height) {
                    currentSection = section;
                    break;
                }
            }
        }

        // Update Desktop Links
        navLinks.forEach(link => {
            const href = link.getAttribute('href');
            if (href === `#${currentSection}`) {
                link.classList.add('text-red-600', 'font-semibold');
                link.classList.remove('text-gray-600');
            } else {
                link.classList.remove('text-red-600', 'font-semibold');
                link.classList.add('text-gray-600');
            }
        });

        // Update Mobile Links
        mobileNavLinks.forEach(link => {
            const href = link.getAttribute('href');
            if (href === `#${currentSection}`) {
                link.classList.add('text-red-600', 'bg-red-50', 'font-semibold');
                link.classList.remove('text-gray-600');
            } else {
                link.classList.remove('text-red-600', 'bg-red-50', 'font-semibold');
                link.classList.add('text-gray-600');
            }
        });
    }

    window.addEventListener('scroll', handleScroll);
    handleScroll(); // Run once initially

    // -------------------------------------------------------------
    // FAQ Accordion
    // -------------------------------------------------------------
    const faqButtons = document.querySelectorAll('.faq-btn');
    faqButtons.forEach(button => {
        button.addEventListener('click', () => {
            const container = button.closest('.faq-container');
            if (!container) return;
            const answer = container.querySelector('.faq-answer');
            const icon = container.querySelector('.faq-icon');
            
            if (answer && icon) {
                const isOpen = !answer.classList.contains('hidden');
                if (isOpen) {
                    answer.classList.add('hidden');
                    icon.classList.remove('rotate-180');
                } else {
                    answer.classList.remove('hidden');
                    icon.classList.add('rotate-180');
                }
            }
        });
    });

    // -------------------------------------------------------------
    // Toast Notification Utility
    // -------------------------------------------------------------
    const toastContainer = document.getElementById('toast-container');
    
    function showToast(message: string, type: 'success' | 'error' = 'success') {
        if (!toastContainer) return;
        
        const toast = document.createElement('div');
        toast.className = `flex items-center w-full max-w-md p-4 mb-4 text-gray-900 bg-white rounded-lg shadow-xl border-l-4 transition-all duration-300 transform translate-y-2 opacity-0 ${
            type === 'success' ? 'border-emerald-500' : 'border-red-500'
        }`;
        
        const iconHtml = type === 'success' 
            ? `<div class="inline-flex items-center justify-center flex-shrink-0 w-8 h-8 text-emerald-500 bg-emerald-100 rounded-lg">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
               </div>`
            : `<div class="inline-flex items-center justify-center flex-shrink-0 w-8 h-8 text-red-500 bg-red-100 rounded-lg">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
               </div>`;

        toast.innerHTML = `
            ${iconHtml}
            <div class="ml-3 text-sm font-medium pr-8">${message}</div>
            <button type="button" class="ml-auto -mx-1.5 -my-1.5 bg-white text-gray-400 hover:text-gray-900 rounded-lg focus:ring-2 focus:ring-gray-300 p-1.5 hover:bg-gray-100 inline-flex items-center justify-center h-8 w-8 close-toast-btn">
                <span class="sr-only">Close</span>
                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        `;
        
        toastContainer.appendChild(toast);
        
        // Trigger entrance animation
        setTimeout(() => {
            toast.classList.remove('translate-y-2', 'opacity-0');
        }, 10);
        
        // Setup dismiss action
        const closeBtn = toast.querySelector('.close-toast-btn');
        if (closeBtn) {
            closeBtn.addEventListener('click', () => {
                toast.classList.add('opacity-0');
                setTimeout(() => toast.remove(), 300);
            });
        }
        
        // Auto remove toast after 4 seconds
        setTimeout(() => {
            if (toast.parentNode) {
                toast.classList.add('opacity-0');
                setTimeout(() => toast.remove(), 300);
            }
        }, 4000);
    }

    // -------------------------------------------------------------
    // Register Modal & Preselection Logic
    // -------------------------------------------------------------
    const registerModal = document.getElementById('register-modal');
    const openRegisterBtns = document.querySelectorAll('.open-register-btn');
    const closeRegisterBtn = document.getElementById('close-register-btn');
    const categorySelect = document.getElementById('category-select') as HTMLSelectElement;

    function openModal(preselectedCategory: string = '') {
        if (!registerModal) return;
        registerModal.classList.remove('hidden');
        registerModal.classList.add('flex');
        document.body.style.overflow = 'hidden'; // prevent background scrolling

        if (categorySelect && preselectedCategory) {
            // Find option matching title
            for (let i = 0; i < categorySelect.options.length; i++) {
                if (categorySelect.options[i].text.toLowerCase().includes(preselectedCategory.toLowerCase()) || 
                    categorySelect.options[i].value === preselectedCategory) {
                    categorySelect.selectedIndex = i;
                    break;
                }
            }
        }
    }

    function closeModal() {
        if (!registerModal) return;
        registerModal.classList.add('hidden');
        registerModal.classList.remove('flex');
        document.body.style.overflow = ''; // restore scrolling
    }

    openRegisterBtns.forEach(btn => {
        btn.addEventListener('click', () => {
            const category = btn.getAttribute('data-category') || '';
            openModal(category);
        });
    });

    if (closeRegisterBtn) {
        closeRegisterBtn.addEventListener('click', closeModal);
    }

    // Close modal on background click
    if (registerModal) {
        registerModal.addEventListener('click', (e) => {
            if (e.target === registerModal) {
                closeModal();
            }
        });
    }

    // -------------------------------------------------------------
    // Registrations Loading & Rendering
    // -------------------------------------------------------------
    const regListContainer = document.getElementById('registrations-list');
    const regCountBadges = document.querySelectorAll('.reg-count-badge');

    async function loadRegistrations() {
        try {
            const res = await fetch('/registrations');
            if (!res.ok) throw new Error();
            const data = await res.json();
            
            if (data.success && Array.isArray(data.data)) {
                // Update badge counts
                regCountBadges.forEach(badge => {
                    badge.textContent = data.data.length.toString();
                });

                if (regListContainer) {
                    if (data.data.length === 0) {
                        regListContainer.innerHTML = `
                            <div class="text-center py-8 text-gray-500">
                                <p class="text-sm">Belum ada tim yang mendaftar.</p>
                                <p class="text-xs mt-1">Jadilah kontingen pertama yang mendaftarkan sekolahmu!</p>
                            </div>
                        `;
                        return;
                    }

                    regListContainer.innerHTML = data.data.map((reg: any) => `
                        <div class="bg-gray-50 p-4 rounded-xl border border-gray-100 hover:border-gray-200 transition-all duration-300">
                            <div class="flex flex-wrap items-start justify-between gap-2">
                                <div>
                                    <h4 class="font-bold text-gray-900 text-base flex items-center gap-1.5">
                                        <svg class="w-4 h-4 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                                        ${escapeHtml(reg.school_name)}
                                    </h4>
                                    <p class="text-xs text-gray-500 mt-1 flex items-center gap-1">
                                        <span class="font-semibold text-gray-700">Pembimbing:</span> ${escapeHtml(reg.mentor_name)}
                                    </p>
                                </div>
                                <span class="px-2.5 py-1 text-xs font-bold bg-red-50 text-red-600 rounded-full border border-red-100">
                                    ${escapeHtml(reg.category)}
                                </span>
                            </div>
                            <div class="mt-3 pt-3 border-t border-gray-100 grid grid-cols-2 gap-2 text-xs text-gray-600">
                                <div><span class="font-medium text-gray-700">Kapten:</span> ${escapeHtml(reg.captain_name)}</div>
                                <div><span class="font-medium text-gray-700">Anggota 1:</span> ${escapeHtml(reg.member_1)}</div>
                                <div><span class="font-medium text-gray-700">Anggota 2:</span> ${escapeHtml(reg.member_2)}</div>
                                <div><span class="font-medium text-gray-700">Anggota 3:</span> ${escapeHtml(reg.member_3)}</div>
                            </div>
                        </div>
                    `).join('');
                }
            }
        } catch (error) {
            console.error('Failed to load registrations:', error);
        }
    }

    function escapeHtml(text: string): string {
        return text
            .replace(/&/g, "&amp;")
            .replace(/</g, "&lt;")
            .replace(/>/g, "&gt;")
            .replace(/"/g, "&quot;")
            .replace(/'/g, "&#039;");
    }

    // Load registrations initially
    loadRegistrations();

    // -------------------------------------------------------------
    // Registration AJAX Form Submission
    // -------------------------------------------------------------
    const registerForm = document.getElementById('register-form') as HTMLFormElement;
    
    if (registerForm) {
        registerForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            
            const submitBtn = registerForm.querySelector('button[type="submit"]') as HTMLButtonElement;
            const originalBtnText = submitBtn ? submitBtn.innerHTML : 'Daftar';
            
            if (submitBtn) {
                submitBtn.disabled = true;
                submitBtn.innerHTML = `
                    <svg class="animate-spin -ml-1 mr-3 h-5 w-5 text-white inline-block" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                    Menyimpan...
                `;
            }

            const formData = new FormData(registerForm);
            
            try {
                const res = await fetch('/register', {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                });

                const data = await res.json();

                if (res.ok && data.success) {
                    showToast(data.message, 'success');
                    registerForm.reset();
                    closeModal();
                    // Reload active registration list and update badges
                    loadRegistrations();
                } else {
                    const errMsg = data.message || 'Terjadi kesalahan. Pastikan semua field terisi valid.';
                    showToast(errMsg, 'error');
                }
            } catch (error) {
                showToast('Gagal menghubungi server. Periksa koneksi internet Anda.', 'error');
            } finally {
                if (submitBtn) {
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = originalBtnText;
                }
            }
        });
    }

    // -------------------------------------------------------------
    // Contact AJAX Form Submission
    // -------------------------------------------------------------
    const contactForm = document.getElementById('contact-form') as HTMLFormElement;
    
    if (contactForm) {
        contactForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            
            const submitBtn = contactForm.querySelector('button[type="submit"]') as HTMLButtonElement;
            const originalBtnText = submitBtn ? submitBtn.innerHTML : 'Kirim Pesan';
            
            if (submitBtn) {
                submitBtn.disabled = true;
                submitBtn.innerHTML = `
                    <svg class="animate-spin -ml-1 mr-3 h-5 w-5 text-white inline-block" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                    Mengirim...
                `;
            }

            const formData = new FormData(contactForm);
            
            try {
                const res = await fetch('/contact', {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                });

                const data = await res.json();

                if (res.ok && data.success) {
                    showToast(data.message, 'success');
                    contactForm.reset();
                } else {
                    const errMsg = data.message || 'Terjadi kesalahan saat mengirim pesan.';
                    showToast(errMsg, 'error');
                }
            } catch (error) {
                showToast('Gagal menghubungi server. Silakan coba beberapa saat lagi.', 'error');
            } finally {
                if (submitBtn) {
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = originalBtnText;
                }
            }
        });
    }

});
