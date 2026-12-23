/**
 * taut.in — Core Client Interactions
 */

// ==========================================
// Theme (Dark / Light Mode)
// ==========================================
function initTheme() {
    const savedTheme = localStorage.getItem('tautin-theme');
    const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
    const theme = savedTheme || (prefersDark ? 'dark' : 'light');
    document.documentElement.setAttribute('data-theme', theme);
    updateThemeIcon(theme);
}

function updateThemeIcon(theme) {
    const nextThemeLabel = theme === 'dark' ? 'Aktifkan tema terang' : 'Aktifkan tema gelap';

    document.querySelectorAll('.btn-theme-toggle').forEach((button) => {
        button.setAttribute('aria-label', nextThemeLabel);
        button.setAttribute('title', nextThemeLabel);
    });
}

function toggleTheme() {
    const current = document.documentElement.getAttribute('data-theme') || 'light';
    const next = current === 'dark' ? 'light' : 'dark';
    document.documentElement.setAttribute('data-theme', next);
    localStorage.setItem('tautin-theme', next);
    updateThemeIcon(next);
}

// Init theme immediately to avoid flash
initTheme();

document.addEventListener("DOMContentLoaded", () => {
    // Theme toggle button
    document.querySelectorAll('.btn-theme-toggle').forEach((themeToggle) => {
        themeToggle.addEventListener('click', toggleTheme);
    });

    document.querySelectorAll('.styled-dropdown').forEach((dropdown) => {
        const summary = dropdown.querySelector('summary');

        document.addEventListener('click', (event) => {
            if (!dropdown.contains(event.target)) {
                dropdown.open = false;
            }
        });

        dropdown.addEventListener('keydown', (event) => {
            if (event.key === 'Escape') {
                dropdown.open = false;
                summary.focus();
            }
        });
    });

    // ==========================================
    // 0. User Dropdown Menu (Top Right Navbar)
    // ==========================================
    const dropdownWrap = document.getElementById("user-dropdown-wrap");
    const dropdownBtn = document.getElementById("user-dropdown-btn");
    const dropdownMenu = document.getElementById("user-dropdown-menu");

    if (dropdownBtn && dropdownMenu) {
        dropdownBtn.addEventListener("click", (e) => {
            e.stopPropagation();
            const isOpen = dropdownMenu.classList.contains("show");
            if (isOpen) {
                dropdownMenu.classList.remove("show");
                dropdownBtn.setAttribute("aria-expanded", "false");
            } else {
                dropdownMenu.classList.add("show");
                dropdownBtn.setAttribute("aria-expanded", "true");
            }
        });

        // Close dropdown when clicking outside
        document.addEventListener("click", (e) => {
            if (dropdownWrap && !dropdownWrap.contains(e.target)) {
                dropdownMenu.classList.remove("show");
                dropdownBtn.setAttribute("aria-expanded", "false");
            }
        });
    }

    // ==========================================
    // 1. Hero Claim Bar Interaction
    // ==========================================
    const heroInput = document.getElementById("hero-alias-input");
    const heroClaimBtn = document.getElementById("hero-claim-btn");

    if (heroInput && heroClaimBtn) {
        const handleHeroClaim = (e) => {
            e.preventDefault();
            const aliasVal = encodeURIComponent(heroInput.value.trim());
            const targetUrl = heroClaimBtn.getAttribute("href");
            const sep = targetUrl.includes("?") ? "&" : "?";
            window.location.href = aliasVal ? `${targetUrl}${sep}alias=${aliasVal}` : targetUrl;
        };

        heroClaimBtn.addEventListener("click", handleHeroClaim);
        heroInput.addEventListener("keydown", (e) => {
            if (e.key === "Enter") handleHeroClaim(e);
        });
    }

    // Pre-fill alias if present in query string on short-link page
    const urlParams = new URLSearchParams(window.location.search);
    const customCodeInput = document.getElementById("custom_code");
    if (customCodeInput && urlParams.get("alias")) {
        customCodeInput.value = urlParams.get("alias");
    }

    // ==========================================
    // 2. Mobile Navigation Toggle
    // ==========================================
    const navToggle = document.getElementById("nav-toggle");
    const navMenu = document.getElementById("nav-menu");

    if (navToggle && navMenu) {
        navToggle.addEventListener("click", () => {
            navMenu.classList.toggle("open");
            const icon = navToggle.querySelector("i");
            if (icon) {
                if (navMenu.classList.contains("open")) {
                    icon.classList.remove("fa-bars");
                    icon.classList.add("fa-xmark");
                } else {
                    icon.classList.remove("fa-xmark");
                    icon.classList.add("fa-bars");
                }
            }
        });
    }

    const profileSettings = document.querySelector(".profile-settings-layout");
    if (profileSettings) {
        const links = Array.from(profileSettings.querySelectorAll("[data-profile-section]"));
        const panels = Array.from(profileSettings.querySelectorAll(".profile-panel"));

        links.forEach((link) => {
            link.addEventListener("click", (event) => {
                event.preventDefault();
                const section = link.dataset.profileSection;

                links.forEach((item) => {
                    const isActive = item === link;
                    item.classList.toggle("active", isActive);
                    if (isActive) {
                        item.setAttribute("aria-current", "page");
                    } else {
                        item.removeAttribute("aria-current");
                    }
                });

                panels.forEach((panel) => {
                    panel.hidden = panel.id !== `profile-section-${section}`;
                });

                window.history.replaceState(null, "", link.href);
            });
        });
    }

    // ==========================================
    // 3. Unified Smart Link Form Submission
    // ==========================================
    const linkForm = document.getElementById("unified-link-form");
    const submitBtn = document.getElementById("btn-submit-link");
    const btnSpinner = document.getElementById("btn-spinner");
    const resultCard = document.getElementById("result-card");
    const resultLink = document.getElementById("result-link");
    const resultExpiry = document.getElementById("result-expiry");
    const resultPasswordRow = document.getElementById("result-password-row");
    const resultQrImg = document.getElementById("result-qr-img");
    const btnDownloadQr = document.getElementById("btn-download-qr");
    const btnCopyResult = document.getElementById("btn-copy-result");
    const copyBtnLabel = document.getElementById("copy-btn-label");

    if (linkForm && submitBtn) {
        linkForm.addEventListener("submit", function (e) {
            e.preventDefault();

            // Set loading state
            submitBtn.disabled = true;
            if (btnSpinner) btnSpinner.classList.remove("hidden");

            const url = linkForm.getAttribute("action");
            const formData = $(linkForm).serialize();

            $.ajax({
                type: "POST",
                url: url,
                data: formData,
                headers: {
                    "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
                },
                success: function (res) {
                    submitBtn.disabled = false;
                    if (btnSpinner) btnSpinner.classList.add("hidden");

                    if (res.link) {
                        resultLink.href = res.link;
                        resultLink.textContent = res.link;
                        resultExpiry.textContent = res.is_one_time ? '⚡ Sekali Pakai (Hangus setelah 1x dibuka)' : (res.expired_at || 'Permanen');

                        if (resultPasswordRow) {
                            if (res.is_password_protected) {
                                resultPasswordRow.classList.remove("hidden");
                            } else {
                                resultPasswordRow.classList.add("hidden");
                            }
                        }

                        if (res.qr_code && resultQrImg) {
                            resultQrImg.src = res.qr_code;
                            if (btnDownloadQr) {
                                btnDownloadQr.onclick = function () {
                                    const a = document.createElement("a");
                                    a.href = res.qr_code;
                                    a.download = `tautin-${res.code}-qr.png`;
                                    document.body.appendChild(a);
                                    a.click();
                                    document.body.removeChild(a);
                                };
                            }
                        }

                        resultCard.classList.remove("hidden");

                        // Copy button handler for newly generated link
                        if (btnCopyResult) {
                            btnCopyResult.onclick = function () {
                                copyToClipboard(res.link);
                                if (copyBtnLabel) {
                                    copyBtnLabel.textContent = "Disalin!";
                                    setTimeout(() => { copyBtnLabel.textContent = "Salin"; }, 2000);
                                }
                            };
                        }

                        // Smooth scroll to result
                        $('html, body').animate({
                            scrollTop: $(resultCard).offset().top - 120
                        }, 500);

                        showToast("Tautan pintar berhasil dibuat!", "#10b981");
                    } else {
                        showToast("Gagal membuat tautan, silakan coba lagi.", "#ef4444");
                    }
                },
                error: function (xhr) {
                    submitBtn.disabled = false;
                    if (btnSpinner) btnSpinner.classList.add("hidden");

                    if (xhr.status === 401) {
                        showToast("Silakan masuk dengan akun Anda terlebih dahulu!", "#f59e0b");
                        setTimeout(() => {
                            window.location.href = "/login";
                        }, 1500);
                        return;
                    }

                    let message = "Terjadi kesalahan, periksa inputan Anda!";
                    if (xhr.responseJSON?.errors) {
                        const firstKey = Object.keys(xhr.responseJSON.errors)[0];
                        message = xhr.responseJSON.errors[firstKey][0];
                    } else if (xhr.responseJSON?.message) {
                        message = xhr.responseJSON.message;
                    } else if (xhr.responseJSON?.error) {
                        message = xhr.responseJSON.error;
                    }

                    showToast(message, "#ef4444");
                }
            });
        });
    }
});

// ==========================================
// 4. Helper: Toggle Password Visibility
// ==========================================
function togglePasswordVisibility(inputId) {
    const input = document.getElementById(inputId);
    const eye = document.getElementById(inputId + "-eye");
    if (!input) return;

    if (input.type === "password") {
        input.type = "text";
        if (eye) {
            eye.classList.remove("fa-eye");
            eye.classList.add("fa-eye-slash");
        }
    } else {
        input.type = "password";
        if (eye) {
            eye.classList.remove("fa-eye-slash");
            eye.classList.add("fa-eye");
        }
    }
}

// ==========================================
// 5. Helper: Copy to Clipboard
// ==========================================
function copyToClipboard(text) {
    if (!text) return;

    if (navigator.clipboard && window.isSecureContext) {
        navigator.clipboard.writeText(text).then(() => {
            showToast("Tautan berhasil disalin!", "#2563eb");
        }).catch(() => {
            fallbackCopy(text);
        });
    } else {
        fallbackCopy(text);
    }
}

function fallbackCopy(text) {
    const textArea = document.createElement("textarea");
    textArea.value = text;
    textArea.style.position = "fixed";
    textArea.style.left = "-999999px";
    document.body.appendChild(textArea);
    textArea.focus();
    textArea.select();
    try {
        document.execCommand("copy");
        showToast("Tautan berhasil disalin!", "#2563eb");
    } catch (err) {
        showToast("Gagal menyalin tautan.", "#ef4444");
    }
    document.body.removeChild(textArea);
}

// ==========================================
// 6. Helper: QR Code Modal (Dashboard)
// ==========================================
function openQrModal(imgSrc, code) {
    const modal = document.getElementById("qr-modal");
    const modalImg = document.getElementById("modal-qr-img");
    const modalCode = document.getElementById("modal-qr-code");
    const downloadBtn = document.getElementById("modal-download-btn");

    if (modal && modalImg) {
        modalImg.src = imgSrc;
        if (modalCode) modalCode.textContent = "taut.in/" + code;
        if (downloadBtn) {
            downloadBtn.href = imgSrc;
            downloadBtn.download = `tautin-${code}-qr.png`;
        }
        modal.classList.add("show");
    }
}

function closeQrModal(event, force = false) {
    const modal = document.getElementById("qr-modal");
    if (!modal) return;

    if (force || event.target === modal) {
        modal.classList.remove("show");
    }
}

// ==========================================
// 7. Helper: Toast Notification
// ==========================================
function showToast(text, bgColor = "#2563eb") {
    if (typeof Toastify === "function") {
        Toastify({
            text: text,
            duration: 3200,
            gravity: "bottom",
            position: "center",
            stopOnFocus: true,
            style: {
                background: bgColor,
                borderRadius: "10px",
                boxShadow: "0 8px 16px rgba(0,0,0,0.15)",
                fontWeight: "600",
                fontSize: "14px",
                padding: "10px 20px"
            },
        }).showToast();
    } else {
        alert(text);
    }
}
