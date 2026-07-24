<aside class="sidebar shadow-lg d-flex flex-column">
    <!-- الشعار -->
    <a href="{{ route('dashboard') }}" class="sidebar-brand">
        <i class="fa-solid fa-city ms-2 text-primary"></i> عقارات برو
    </a>
    
    <!-- القائمة (أضفنا flex-grow-1 لتأخذ باقي المساحة المتاحة) -->
    <ul class="sidebar-nav d-flex flex-column flex-grow-1 w-100 mb-0">
        
        <li class="nav-heading text-uppercase text-muted fs-7 fw-bold mt-3 mb-2 px-3">الرئيسية</li>
        <li>
            <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <i class="fa-solid fa-chart-pie"></i> لوحة التحكم
            </a>
        </li>
        
        <li class="nav-heading text-uppercase text-muted fs-7 fw-bold mt-4 mb-2 px-3">إدارة الأملاك</li>
        <li>
            <a href="{{ route('properties.index') }}" class="{{ request()->routeIs('properties.index') ? 'active' : '' }}">
                <i class="fa-solid fa-table-list"></i> قائمة العقارات
            </a>
        </li>
     <!-- إخفاء إضافة عقار عن المستخدم العادي -->
        @if(auth()->check() && auth()->user()->hasRole('admin'))
            <li>
                <a href="{{ route('properties.create') }}" class="{{ request()->routeIs('properties.create') ? 'active' : '' }}">
                    <i class="fa-solid fa-plus"></i> إضافة عقار
                </a>
            </li>
        @endif
        <!-- شرط التحقق من صلاحية الأدمن -->
        @if(auth()->check() && auth()->user()->hasRole('admin'))
            
            <li class="nav-heading text-uppercase text-muted fs-7 fw-bold mt-4 mb-2 px-3">التقارير</li>
            <li>
                <a href="{{ route('properties.report') }}" class="{{ request()->routeIs('properties.report') ? 'active' : '' }}">
                    <i class="fa-solid fa-file-pdf"></i> تقرير كل الأملاك
                </a>
            </li>
            <li>
                <a href="{{ route('reports.sales') }}" class="{{ request()->routeIs('reports.sales') ? 'active' : '' }}">
                    <i class="fa-solid fa-file-invoice-dollar"></i> تقرير المبيعات
                </a>
            </li>
            <li>
                <a href="{{ route('reports.rentals') }}" class="{{ request()->routeIs('reports.rentals') ? 'active' : '' }}">
                    <i class="fa-solid fa-file-contract"></i> تقرير الإيجارات
                </a>
            </li>
            
        @endif
        <!-- نهاية شرط الأدمن -->
        <li class="nav-heading text-uppercase text-muted fs-7 fw-bold mt-4 mb-2 px-3">التقارير</li>
       
        
     
        <!-- زر تسجيل الخروج (mt-auto تجبره على النزول لأسفل الشاشة) -->
        <li class="mt-auto pb-4">
            <hr style="border-color: rgba(255,255,255,0.1); margin: 0 1.5rem 1rem 1.5rem;">
            <form method="POST" action="{{ route('logout') }}" class="px-2">
                @csrf
                <a href="{{ route('logout') }}" onclick="event.preventDefault(); this.closest('form').submit();" style="color: #ff4d4d; display: flex; align-items: center; padding: 0.8rem 1rem; text-decoration: none; border-radius: 0.5rem; font-weight: 500; transition: all 0.2s ease;" onmouseover="this.style.backgroundColor='rgba(255, 77, 77, 0.1)'" onmouseout="this.style.backgroundColor='transparent'">
                    <i class="fa-solid fa-arrow-right-from-bracket" style="margin-left: 15px; font-size: 1.2rem; width: 25px; text-align: center;"></i> تسجيل الخروج
                </a>
            </form>
        </li>
        
    </ul>
</aside>