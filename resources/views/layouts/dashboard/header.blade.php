    <!-- ======= Header ======= -->
    <header id="header" class="header fixed-top d-flex align-items-center">

        <div class="d-flex align-items-center justify-content-between">
            <a href="{{ route('dashboard') }}" class="logo d-flex align-items-center text-decoration-none" style="width: auto; gap: 10px;">
                <span class="d-inline-flex align-items-center justify-content-center flex-shrink-0"
                      style="width: 40px; height: 40px; background: #ffffff; padding: 3px; border-radius: 9px; box-shadow: 0 2px 6px rgba(0,0,0,0.18);">
                    <img src="{{ asset('frontend/img/logouis.png') }}" alt="Logo Universitas Ibnu Sina" style="width: 100%; height: 100%; max-height: 34px; object-fit: contain; margin: 0;">
                </span>
                <span class="d-none d-lg-flex flex-column" style="line-height: 1.15;">
                    <span class="fw-bold text-white" style="font-size: 14.5px; letter-spacing: 0.4px; white-space: nowrap;">UNIVERSITAS IBNU SINA</span>
                    <span style="font-size: 9px; letter-spacing: 1.3px; color: rgba(255,255,255,0.82); margin-top: 2px; white-space: nowrap;">BATAM &middot; KEPULAUAN RIAU</span>
                </span>
            </a>
            <i class="bi bi-list toggle-sidebar-btn ms-3" style="color: {{ $themeSetting->admin_header_text_color ?? '#ffffff' }}; font-size: 26px; cursor: pointer;"></i>
        </div><!-- End Logo -->

        {{-- Admin Menu Search Bar --}}
        <div class="admin-menu-search-wrap d-none d-md-block ms-3 position-relative" style="flex: 1; max-width: 440px;">
            <div class="admin-menu-search-box d-flex align-items-center">
                <i class="bi bi-search admin-search-icon"></i>
                <input type="search"
                       id="adminMenuSearchInput"
                       class="admin-menu-search-input"
                       placeholder="Cari menu, halaman, pengaturan..."
                       autocomplete="off"
                       aria-label="Cari menu halaman admin">
                <kbd class="admin-search-kbd" title="Tekan / untuk mencari">/</kbd>
            </div>
            <div id="adminMenuSearchDropdown" class="admin-menu-search-dropdown d-none" role="listbox"></div>
        </div>

        <nav class="header-nav ms-auto">
            <ul class="d-flex align-items-center">

                <li class="nav-item me-3 d-none d-md-block">
                    <a href="{{ route('homepage') }}" target="_blank" class="btn btn-sm rounded-pill px-3 py-1" style="font-size: 12.5px; background: {{ $themeSetting->admin_accent_color ?? '#FED802' }}; color: {{ $themeSetting->admin_primary_color ?? '#046B26' }}; font-weight: 700; border: none; box-shadow: 0 2px 6px rgba(0,0,0,0.15);">
                        <i class="bi bi-globe2 me-1"></i> Website Utama
                    </a>
                </li>

                <li class="nav-item dropdown pe-3">
                    <a class="nav-link nav-profile d-flex align-items-center pe-0" href="#" data-bs-toggle="dropdown">
                        <div class="rounded-circle d-flex align-items-center justify-content-center fw-bold shadow-sm"
                             style="width:36px;height:36px;background: {{ $themeSetting->admin_accent_color ?? '#FED802' }}; color: {{ $themeSetting->admin_primary_color ?? '#046B26' }}; border: 2px solid rgba(255,255,255,0.4); font-size:13px;">
                            {{ strtoupper(substr(Auth::user()->name ?? 'AD', 0, 2)) }}
                        </div>
                        <span class="d-none d-md-block dropdown-toggle ps-2 fw-semibold" style="color: {{ $themeSetting->admin_header_text_color ?? '#ffffff' }};">{{ Auth::user()->name ?? 'Admin' }}</span>
                    </a><!-- End Profile Image Icon -->

                    <ul class="dropdown-menu dropdown-menu-end dropdown-menu-arrow profile">
                        <li class="dropdown-header text-start">
                            <h6 class="mb-0 fw-bold" style="color: {{ $themeSetting->admin_primary_color ?? '#046B26' }};">{{ Auth::user()->name ?? 'Admin' }}</h6>
                            <span class="text-muted small">{{ ucfirst(Auth::user()->roles ?? 'admin') }} — UIS</span>
                        </li>
                        <li>
                            <hr class="dropdown-divider">
                        </li>

                        <li>
                            <a class="dropdown-item d-flex align-items-center" href="{{ route('user.my-profile') }}">
                                <i class="bi bi-person me-2" style="color: {{ $themeSetting->admin_primary_color ?? '#046B26' }};"></i>
                                <span>My Profile</span>
                            </a>
                        </li>
                        <li>
                            <hr class="dropdown-divider">
                        </li>

                        <li>
                            <a class="dropdown-item d-flex align-items-center" href="{{ route('user.my-profile') }}">
                                <i class="bi bi-key me-2" style="color: #b45309;"></i>
                                <span>Update Password</span>
                            </a>
                        </li>
                        <li>
                            <hr class="dropdown-divider">
                        </li>

                        <li>
                            <a class="dropdown-item d-flex align-items-center text-danger" href="{{ route('logout') }}" onclick="return confirmLogout(event, '{{ route('logout') }}')">
                                <i class="bi bi-box-arrow-right me-2 text-danger"></i>
                                <span class="fw-semibold">Sign Out</span>
                            </a>
                        </li>

                    </ul><!-- End Profile Dropdown Items -->
                </li><!-- End Profile Nav -->

            </ul>
        </nav><!-- End Icons Navigation -->

    </header><!-- End Header -->

    <style>
        .admin-menu-search-box {
            background: #ffffff;
            border: 1px solid rgba(255, 255, 255, 0.45);
            border-radius: 999px;
            padding: 5px 10px 5px 14px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.12);
            transition: box-shadow 0.2s ease, border-color 0.2s ease;
        }
        .admin-menu-search-box:focus-within {
            border-color: #FED802;
            box-shadow: 0 0 0 3px rgba(254, 216, 2, 0.28);
        }
        .admin-search-icon {
            color: #64748b;
            font-size: 14px;
            margin-right: 8px;
            flex-shrink: 0;
        }
        .admin-menu-search-input {
            border: none;
            outline: none;
            background: transparent;
            width: 100%;
            font-size: 13px;
            color: #1e293b;
        }
        .admin-menu-search-input::placeholder {
            color: #94a3b8;
        }
        .admin-search-kbd {
            background: #f8fafc;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            color: #64748b;
            font-size: 11px;
            font-weight: 700;
            padding: 1px 7px;
            line-height: 1.4;
            flex-shrink: 0;
        }
        .admin-menu-search-dropdown {
            position: absolute;
            top: calc(100% + 6px);
            left: 0;
            right: 0;
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            box-shadow: 0 12px 28px rgba(15, 23, 42, 0.16);
            max-height: 360px;
            overflow-y: auto;
            z-index: 1050;
            padding: 6px;
        }
        .admin-search-result-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            padding: 8px 12px;
            border-radius: 8px;
            text-decoration: none;
            color: #1e293b;
            font-size: 13px;
            transition: background-color 0.15s ease;
        }
        .admin-search-result-item:hover,
        .admin-search-result-item.is-selected {
            background: #f0fdf4;
            color: #046B26;
        }
        .admin-search-result-group {
            font-size: 11px;
            color: #64748b;
            white-space: nowrap;
        }
        .admin-search-empty {
            padding: 14px 12px;
            text-align: center;
            color: #64748b;
            font-size: 12.5px;
        }
    </style>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const input = document.getElementById('adminMenuSearchInput');
            const dropdown = document.getElementById('adminMenuSearchDropdown');
            if (!input || !dropdown) return;

            let menuItems = [];
            let selectedIdx = -1;

            function collectSidebarMenus() {
                const list = [];
                const seen = new Set();
                const sidebar = document.getElementById('sidebar-nav');
                if (!sidebar) return list;

                sidebar.querySelectorAll('a[href]').forEach((a) => {
                    const href = a.getAttribute('href') || '';
                    if (!href || href === '#' || href.startsWith('javascript:')) return;

                    const label = (a.textContent || '').replace(/\s+/g, ' ').trim();
                    if (!label) return;

                    let group = 'Menu Utama';
                    const parentUl = a.closest('ul.nav-content');
                    if (parentUl) {
                        const parentItem = parentUl.closest('li.nav-item');
                        const parentToggle = parentItem ? parentItem.querySelector(':scope > a.nav-link') : null;
                        if (parentToggle) {
                            group = (parentToggle.textContent || '').replace(/\s+/g, ' ').trim();
                        }
                    }

                    const uniq = href + '|' + label;
                    if (seen.has(uniq)) return;
                    seen.add(uniq);

                    list.push({ label, group, href });
                });

                return list;
            }

            function renderResults(query) {
                if (menuItems.length === 0) {
                    menuItems = collectSidebarMenus();
                }

                const q = query.trim().toLowerCase();
                if (!q) {
                    dropdown.classList.add('d-none');
                    dropdown.innerHTML = '';
                    selectedIdx = -1;
                    return;
                }

                const matches = menuItems
                    .filter(item => item.label.toLowerCase().includes(q) || item.group.toLowerCase().includes(q))
                    .slice(0, 12);

                selectedIdx = matches.length > 0 ? 0 : -1;

                if (matches.length === 0) {
                    dropdown.innerHTML = '<div class="admin-search-empty"><i class="bi bi-search me-1"></i>Menu tidak ditemukan untuk "<strong>' + q.replace(/</g, '&lt;') + '</strong>"</div>';
                } else {
                    dropdown.innerHTML = matches.map((item, idx) => `
                        <a href="${item.href}" class="admin-search-result-item ${idx === 0 ? 'is-selected' : ''}" data-idx="${idx}">
                            <span class="fw-semibold text-truncate"><i class="bi bi-arrow-return-right me-2 text-success"></i>${item.label}</span>
                            <span class="admin-search-result-group">${item.group}</span>
                        </a>
                    `).join('');
                }

                dropdown.classList.remove('d-none');
            }

            input.addEventListener('input', () => renderResults(input.value));
            input.addEventListener('focus', () => {
                if (input.value.trim() !== '') renderResults(input.value);
            });

            input.addEventListener('keydown', (e) => {
                const items = dropdown.querySelectorAll('.admin-search-result-item');
                if (e.key === 'Escape') {
                    dropdown.classList.add('d-none');
                    input.blur();
                    return;
                }
                if (items.length === 0) return;

                if (e.key === 'ArrowDown') {
                    e.preventDefault();
                    selectedIdx = (selectedIdx + 1) % items.length;
                } else if (e.key === 'ArrowUp') {
                    e.preventDefault();
                    selectedIdx = (selectedIdx - 1 + items.length) % items.length;
                } else if (e.key === 'Enter') {
                    e.preventDefault();
                    const target = items[selectedIdx >= 0 ? selectedIdx : 0];
                    if (target) window.location.href = target.getAttribute('href');
                    return;
                } else {
                    return;
                }

                items.forEach((el, i) => el.classList.toggle('is-selected', i === selectedIdx));
                items[selectedIdx]?.scrollIntoView({ block: 'nearest' });
            });

            // Shortcut keyboard "/" untuk fokus langsung ke pencarian menu
            document.addEventListener('keydown', (e) => {
                if (e.key !== '/' || e.ctrlKey || e.metaKey || e.altKey) return;
                const tag = (document.activeElement?.tagName || '').toLowerCase();
                if (tag === 'input' || tag === 'textarea' || tag === 'select' || document.activeElement?.isContentEditable) {
                    return;
                }
                e.preventDefault();
                input.focus();
                input.select();
            });

            // Tutup dropdown saat klik di luar
            document.addEventListener('click', (e) => {
                if (!e.target.closest('.admin-menu-search-wrap')) {
                    dropdown.classList.add('d-none');
                }
            });
        });
    </script>
