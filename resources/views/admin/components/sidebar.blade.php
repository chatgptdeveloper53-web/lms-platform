<aside class="side-mini-panel with-vertical">
  <div class="iconbar">
    <div>
      <div class="mini-nav">
        <div class="brand-logo d-flex align-items-center justify-content-center">
          <a class="nav-link sidebartoggler" id="headerCollapse" href="javascript:void(0)">
            <iconify-icon icon="solar:hamburger-menu-line-duotone" class="fs-7"></iconify-icon>
          </a>
        </div>
        <ul class="mini-nav-ul" data-simplebar="">
          <li class="mini-nav-item">
            <a href="javascript:void(0)" data-bs-toggle="tooltip" data-bs-custom-class="custom-tooltip" data-bs-placement="right" data-bs-title="Dashboard">
              <iconify-icon icon="solar:layers-line-duotone" class="fs-7"></iconify-icon>
            </a>
          </li>
          <li class="mini-nav-item">
            <a href="javascript:void(0)" data-bs-toggle="tooltip" data-bs-custom-class="custom-tooltip" data-bs-placement="right" data-bs-title="Users">
              <iconify-icon icon="solar:user-line-duotone" class="fs-7"></iconify-icon>
            </a>
          </li>
          <li class="mini-nav-item">
            <a href="javascript:void(0)" data-bs-toggle="tooltip" data-bs-custom-class="custom-tooltip" data-bs-placement="right" data-bs-title="Courses">
              <iconify-icon icon="solar:palette-round-line-duotone" class="fs-7"></iconify-icon>
            </a>
          </li>
        </ul>
      </div>

      <div class="sidebarmenu">
        <div class="brand-logo d-flex align-items-center nav-logo">
          <a href="{{ route('admin.dashboard') }}" class="text-nowrap logo-img">
            <img src="/adminPanel/assets/images/logos/logo.svg" alt="Logo">
          </a>
        </div>

        <nav class="sidebar-nav" data-simplebar="">
          <ul class="sidebar-menu" id="sidebarnav">
            <li class="nav-small-cap">
              <span class="hide-menu">Principal</span>
            </li>

            <li class="sidebar-item">
              <a class="sidebar-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}" aria-expanded="false">
                <iconify-icon icon="solar:atom-line-duotone"></iconify-icon>
                <span class="hide-menu">Tableau de bord</span>
              </a>
            </li>

            <li>
              <span class="sidebar-divider"></span>
            </li>

            <li class="nav-small-cap">
              <span class="hide-menu">Gestion</span>
            </li>

            <!-- Users Management -->
            <li class="sidebar-item">
              <a class="sidebar-link {{ request()->routeIs('admin.users.*', 'admin.instructors.*', 'admin.students.*') ? 'active' : '' }}" href="javascript:void(0)" data-bs-toggle="collapse" data-bs-target="#usersMenu" aria-expanded="{{ request()->routeIs('admin.users.*', 'admin.instructors.*', 'admin.students.*') ? 'true' : 'false' }}">
                <iconify-icon icon="solar:user-line-duotone"></iconify-icon>
                <span class="hide-menu">Utilisateurs</span>
                <iconify-icon icon="solar:chevron-right-line-duotone" class="ms-auto"></iconify-icon>
              </a>
              <ul class="sidebar-submenu collapse {{ request()->routeIs('admin.users.*', 'admin.instructors.*', 'admin.students.*') ? 'show' : '' }}" id="usersMenu">
                <li><a href="{{ route('admin.users.index') }}" class="sidebar-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">Tous les utilisateurs</a></li>
                <li><a href="{{ route('admin.instructors.index') }}" class="sidebar-link {{ request()->routeIs('admin.instructors.*') ? 'active' : '' }}">Instructeurs</a></li>
                <li><a href="{{ route('admin.students.index') }}" class="sidebar-link {{ request()->routeIs('admin.students.*') ? 'active' : '' }}">Étudiants</a></li>
              </ul>
            </li>

            <!-- Course Management -->
            <li class="sidebar-item">
              <a class="sidebar-link {{ request()->routeIs('admin.courses.*', 'admin.categories.*', 'admin.competencies.*', 'admin.content.*') ? 'active' : '' }}" href="javascript:void(0)" data-bs-toggle="collapse" data-bs-target="#coursesMenu" aria-expanded="{{ request()->routeIs('admin.courses.*', 'admin.categories.*', 'admin.competencies.*', 'admin.content.*') ? 'true' : 'false' }}">
                <iconify-icon icon="solar:book-line-duotone"></iconify-icon>
                <span class="hide-menu">Cours et Contenu</span>
                <iconify-icon icon="solar:chevron-right-line-duotone" class="ms-auto"></iconify-icon>
              </a>
              <ul class="sidebar-submenu collapse {{ request()->routeIs('admin.courses.*', 'admin.categories.*', 'admin.competencies.*', 'admin.content.*') ? 'show' : '' }}" id="coursesMenu">
                <li><a href="{{ route('admin.courses.index') }}" class="sidebar-link {{ request()->routeIs('admin.courses.*') ? 'active' : '' }}">Cours</a></li>
                <li><a href="{{ route('admin.categories.index') }}" class="sidebar-link {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">Catégories</a></li>
                <li><a href="{{ route('admin.competencies.index') }}" class="sidebar-link {{ request()->routeIs('admin.competencies.*') ? 'active' : '' }}">Compétences</a></li>
                <li><a href="{{ route('admin.content.index') }}" class="sidebar-link {{ request()->routeIs('admin.content.*') ? 'active' : '' }}">Contenu</a></li>
              </ul>
            </li>

            <!-- Assessment & Feedback -->
            <li class="sidebar-item">
              <a class="sidebar-link {{ request()->routeIs('admin.quizzes.*', 'admin.surveys.*') ? 'active' : '' }}" href="javascript:void(0)" data-bs-toggle="collapse" data-bs-target="#assessmentMenu" aria-expanded="{{ request()->routeIs('admin.quizzes.*', 'admin.surveys.*') ? 'true' : 'false' }}">
                <iconify-icon icon="solar:file-check-line-duotone"></iconify-icon>
                <span class="hide-menu">Évaluation</span>
                <iconify-icon icon="solar:chevron-right-line-duotone" class="ms-auto"></iconify-icon>
              </a>
              <ul class="sidebar-submenu collapse {{ request()->routeIs('admin.quizzes.*', 'admin.surveys.*') ? 'show' : '' }}" id="assessmentMenu">
                <li><a href="{{ route('admin.quizzes.index') }}" class="sidebar-link {{ request()->routeIs('admin.quizzes.*') ? 'active' : '' }}">Quiz et Examens</a></li>
                <li><a href="{{ route('admin.surveys.index') }}" class="sidebar-link {{ request()->routeIs('admin.surveys.*') ? 'active' : '' }}">Sondages</a></li>
              </ul>
            </li>

            <!-- Analytics -->
            <li class="sidebar-item">
              <a class="sidebar-link {{ request()->routeIs('admin.reports.*') ? 'active' : '' }}" href="{{ route('admin.reports.index') }}" aria-expanded="false">
                <iconify-icon icon="solar:chart-line-duotone"></iconify-icon>
                <span class="hide-menu">Rapports</span>
              </a>
            </li>

            <li>
              <span class="sidebar-divider lg"></span>
            </li>

            <li class="nav-small-cap">
              <span class="hide-menu">Compte</span>
            </li>

            <li class="sidebar-item">
              <a class="sidebar-link {{ request()->routeIs('admin.settings') ? 'active' : '' }}" href="{{ route('admin.settings') }}" aria-expanded="false">
                <iconify-icon icon="solar:settings-line-duotone"></iconify-icon>
                <span class="hide-menu">Paramètres</span>
              </a>
            </li>

            <li class="sidebar-item">
              <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="sidebar-link" style="border: none; background: none; width: 100%; text-align: left; padding: 0.75rem 1.5rem; display: flex; align-items: center; gap: 1rem;">
                  <iconify-icon icon="solar:logout-2-line-duotone"></iconify-icon>
                  <span class="hide-menu">Déconnexion</span>
                </button>
              </form>
            </li>
          </ul>
        </nav>
      </div>
    </div>
  </div>
</aside>
