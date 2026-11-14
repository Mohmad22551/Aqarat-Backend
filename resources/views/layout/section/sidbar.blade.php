@php
    $role = auth()->user()?->role ?? 'user';
@endphp

<style>
    .sidebar {
        height: 100vh !important;
        max-height: 100vh !important;
        overflow: hidden !important;
        display: flex !important;
        flex-direction: column !important;
    }

    .sidebar-brand {
        flex: 0 0 auto;
    }

    .sidebar-links-container {
        flex: 1 1 auto;
        min-height: 0;
        overflow-y: auto;
        overflow-x: hidden;
    }

    .sidebar-links-container::-webkit-scrollbar {
        width: 5px;
    }

    .sidebar-links-container::-webkit-scrollbar-track {
        background: transparent;
    }

    .sidebar-links-container::-webkit-scrollbar-thumb {
        background: rgba(255, 255, 255, 0.2);
        border-radius: 10px;
    }

    .sidebar-logout {
        flex: 0 0 auto;
        padding: 12px 18px 18px;
        background: #1f1f31;
        border-top: 1px solid rgba(255, 255, 255, 0.1);
    }

    .sidebar-logout form {
        margin: 0;
    }

    .sidebar-logout-button {
        width: 100%;
        border: 0;
        background: transparent;
        color: #ff5c67;
        display: flex;
        align-items: center;
        gap: 15px;
        padding: 12px 16px;
        border-radius: 8px;
        font-weight: 500;
        text-align: right;
        cursor: pointer;
        transition: background-color 0.2s ease;
    }

    .sidebar-logout-button:hover {
        color: #ff5c67;
        background: rgba(255, 77, 77, 0.12);
    }

    .sidebar-logout-button i {
        width: 25px;
        font-size: 1.2rem;
        text-align: center;
    }
</style>

<aside class="sidebar shadow-lg">

    {{-- الشعار --}}
    <a href="{{ route('dashboard') }}" class="sidebar-brand">
        <i class="fa-solid fa-city ms-2 text-primary"></i>
        عقارات برو
    </a>

    {{-- منطقة الروابط القابلة للتمرير --}}
    <div class="sidebar-links-container">

        <ul class="sidebar-nav d-flex flex-column w-100 mb-0">

            {{-- الرئيسية --}}
            <li class="nav-heading text-uppercase text-muted fs-7 fw-bold mt-3 mb-2 px-3">
                الرئيسية
            </li>

            <li>
                <a href="{{ route('dashboard') }}"
                   class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">

                    <i class="fa-solid fa-chart-pie"></i>
                    لوحة التحكم
                </a>
            </li>

            {{-- إدارة الأملاك --}}
            <li class="nav-heading text-uppercase text-muted fs-7 fw-bold mt-4 mb-2 px-3">
                إدارة الأملاك
            </li>

            <li>
                <a href="{{ route('properties.index') }}"
                   class="{{ request()->routeIs('properties.index') ? 'active' : '' }}">

                    <i class="fa-solid fa-table-list"></i>

                    @if($role === 'admin')
                        قائمة العقارات
                    @elseif($role === 'owner')
                        عقاراتي
                    @else
                        تصفح العقارات
                    @endif
                </a>
            </li>

            {{-- إضافة عقار --}}
            @if(in_array($role, ['admin', 'owner'], true))
                <li>
                    <a href="{{ route('properties.create') }}"
                       class="{{ request()->routeIs('properties.create') ? 'active' : '' }}">

                        <i class="fa-solid fa-plus"></i>
                        إضافة عقار
                    </a>
                </li>
            @endif

            {{-- إدارة العقود --}}
            @if($role === 'admin')
                <li>
                    <a href="{{ route('admin.contracts.index') }}"
                       class="{{ request()->routeIs('admin.contracts.*') ? 'active' : '' }}">

                        <i class="fa-solid fa-file-contract"></i>
                        إدارة العقود
                    </a>
                </li>
            @endif

            {{-- طلبات المهتمين --}}
            @if(in_array($role, ['admin', 'owner'], true))
                <li>
                    <a href="{{ route('inquiries.index') }}"
                       class="{{ request()->routeIs('inquiries.*') ? 'active' : '' }}">

                        <i class="fa-solid fa-envelope"></i>
                        طلبات المهتمين
                    </a>
                </li>
            @endif

            {{-- التقارير --}}
            @if($role === 'admin')

                <li class="nav-heading text-uppercase text-muted fs-7 fw-bold mt-4 mb-2 px-3">
                    التقارير
                </li>

                <li>
                    <a href="{{ route('properties.report') }}"
                       class="{{ request()->routeIs('properties.report') ? 'active' : '' }}">

                        <i class="fa-solid fa-file-pdf"></i>
                        تقرير كل الأملاك
                    </a>
                </li>

                <li>
                    <a href="{{ route('reports.sales') }}"
                       class="{{ request()->routeIs('reports.sales') ? 'active' : '' }}">

                        <i class="fa-solid fa-file-invoice-dollar"></i>
                        تقرير المبيعات
                    </a>
                </li>

                <li>
                    <a href="{{ route('reports.rentals') }}"
                       class="{{ request()->routeIs('reports.rentals') ? 'active' : '' }}">

                        <i class="fa-solid fa-file-contract"></i>
                        تقرير الإيجارات
                    </a>
                </li>

            @endif

        </ul>

    </div>

    {{-- تسجيل الخروج ثابت بالأسفل --}}
    @auth
        <div class="sidebar-logout">

            <form method="POST" action="{{ route('logout') }}">
                @csrf

                <button type="submit" class="sidebar-logout-button">

                    <i class="fa-solid fa-arrow-right-from-bracket"></i>

                    <span>تسجيل الخروج</span>

                </button>
            </form>

        </div>
    @endauth

</aside>