{{-- <header id="header" class="navbar navbar-expand-lg navbar-end navbar-light navbar-absolute-top navbar-show-hide"
    data-hs-header-options='{"fixMoment": 0, "fixEffect": "slide"}'> --}}
{{-- <header id="header" class="navbar navbar-expand-lg navbar-light bg-white"> --}}
<header id="header"
    class="navbar navbar-expand-lg
        {{ $type === 'basic'
            ? 'navbar-light bg-white'
            : 'navbar-end navbar-light navbar-absolute-top navbar-show-hide' }}"
    @if($type !== 'basic')
        data-hs-header-options='{"fixMoment": 0, "fixEffect": "slide"}'
    @endif
>
    <div class="container">
        <nav class="js-mega-menu navbar-nav-wrap">
            <!-- Default Logo -->
            <a class="navbar-brand" href="/" aria-label="Unify">
                <img class="navbar-brand-logo" src="assets/svg/logos/logo.svg" alt="Image Description">
            </a>
            <!-- End Default Logo -->

            <!-- Toggler -->
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavDropdown"
                aria-controls="navbarNavDropdown" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-default">
                    <i class="bi-list"></i>
                </span>
                <span class="navbar-toggler-toggled">
                    <i class="bi-x"></i>
                </span>
            </button>
            <!-- End Toggler -->

            <!-- Collapse -->
            <div class="collapse navbar-collapse" id="navbarNavDropdown">
                <div class="navbar-absolute-top-scroller">
                    <ul class="navbar-nav nav-pills">
                        <!-- Landings -->
                        <li class="hs-has-mega-menu nav-item"
                            data-hs-mega-menu-item-options='{"desktop": {"maxWidth": "40rem"}}'>
                            <a id="landingsMegaMenu" class="hs-mega-menu-invoker nav-link dropdown-toggle"
                                href="#" role="button" aria-expanded="false">Landings</a>

                            <!-- Mega Menu -->
                            <div class="hs-mega-menu dropdown-menu" aria-labelledby="landingsMegaMenu"
                                style="min-width: 25rem;">
                                <div class="row">
                                    <div class="col-lg d-none d-lg-block">
                                        <div class="d-flex align-items-start flex-column bg-light rounded-3 h-100 p-4">
                                            <span class="fs-3 fw-bold d-block">Landings</span>
                                            <p class="text-body">Accelerate the way your business builds modern
                                                sites at scale.</p>
                                            <div class="mt-auto">
                                                <p class="mb-1"><a class="link link-dark link-pointer"
                                                        href="#">Learn more</a></p>
                                                <p class="mb-1"><a class="link link-dark link-pointer"
                                                        href="#">Why Unify Template</a></p>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-sm">
                                        <div class="navbar-dropdown-menu-inner">
                                            <span class="dropdown-header">Classic</span>
                                            <a class="dropdown-item {{ active_class('/') }}" href="/"><i
                                                    class="bi-building me-2"></i> Corporate</a>
                                            <a class="dropdown-item {{ active_class('landing-business') }}"
                                                href="/landing-business"><i class="bi-briefcase me-2"></i> Business
                                                <span class="badge text-primary">New</span></a>
                                            <a class="dropdown-item {{ active_class('landing-consulting') }}"
                                                href="/landing-consulting"><i class="bi-chat-right-dots me-2"></i>
                                                Consulting <span class="badge text-primary">New</span></a>
                                            <a class="dropdown-item {{ active_class('landing-saas') }}"
                                                href="/landing-saas"><i class="bi-tropical-storm me-2"></i> SaaS</a>
                                            <a class="dropdown-item {{ active_class('landing-services') }}"
                                                href="/landing-services"><i class="bi-gear me-2"></i> Services</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </li>
                        <!-- End Landings -->

                        <!-- Pages -->
                        <li class="hs-has-mega-menu nav-item">
                            <a id="pagesMegaMenu" class="hs-mega-menu-invoker nav-link dropdown-toggle" href="#"
                                role="button" aria-expanded="false">Pages</a>

                            <div class="hs-mega-menu hs-position-right dropdown-menu w-100"
                                aria-labelledby="pagesMegaMenu" style="min-width: 42rem;">
                                <div class="navbar-dropdown-menu-inner">
                                    <div class="row">
                                        <div class="col-sm-6 col-lg-3">
                                            <span class="dropdown-header">Company</span>
                                            <a class="dropdown-item {{ active_class('page-about') }}"
                                                href="/page-about">About</a>
                                            <a class="dropdown-item {{ active_class('page-customer-stories') }}"
                                                href="/page-customer-stories">Customer Stories</a>
                                            <a class="dropdown-item {{ active_class('page-customer-story') }}"
                                                href="/page-customer-story">Customer Story</a>
                                            <a class="dropdown-item {{ active_class('page-help-center') }}"
                                                href="/page-help-center">Help Center</a>
                                            <a class="dropdown-item {{ active_class('page-help-center-categories') }}"
                                                href="/page-help-center-categories">Help Center: Categories</a>
                                            <a class="dropdown-item {{ active_class('page-help-center-article') }}"
                                                href="/page-help-center-article">Help Center: Article</a>
                                        </div>

                                        <div class="col-sm-6 col-lg-3 mt-n5 mt-sm-0 mb-3 mb-lg-0">
                                            <span class="dropdown-header invisible">Company</span>
                                            <a class="dropdown-item {{ active_class('page-careers') }}"
                                                href="/page-careers">Careers</a>
                                            <a class="dropdown-item {{ active_class('page-careers-role-overview') }}"
                                                href="/page-careers-role-overview">Careers: Role Overview</a>
                                            <a class="dropdown-item {{ active_class('page-careers-apply') }}"
                                                href="/page-careers-apply">Careers: Apply</a>
                                            <a class="dropdown-item {{ active_class('page-hire-us') }}"
                                                href="/page-hire-us">Hire Us</a>
                                            <a class="dropdown-item {{ active_class('page-login') }}"
                                                href="/page-login">Log In</a>
                                            <a class="dropdown-item {{ active_class('page-signup') }}"
                                                href="/page-signup">Sign Up</a>
                                            <a class="dropdown-item {{ active_class('page-reset-password') }}"
                                                href="/page-reset-password">Forgot Password</a>
                                        </div>

                                        <div class="col-sm-6 col-lg-3 mb-3 mb-lg-0">
                                            <span class="dropdown-header">Portfolio</span>
                                            <a class="dropdown-item {{ active_class('portfolio-modern') }}"
                                                href="/portfolio-modern">Modern</a>
                                            <a class="dropdown-item {{ active_class('portfolio-case-study') }}"
                                                href="/portfolio-case-study">Case Study</a>
                                        </div>

                                        <div class="col-sm-6 col-lg-3">
                                            <span class="dropdown-header">Specialty pages</span>
                                            <a class="dropdown-item {{ active_class('page-pricing') }}"
                                                href="/page-pricing">Pricing</a>
                                            <a class="dropdown-item {{ active_class('page-contacts') }}"
                                                href="/page-contacts">Contacts</a>
                                            <a class="dropdown-item {{ active_class('page-coming-soon') }}"
                                                href="/page-coming-soon">Coming Soon</a>
                                            <a class="dropdown-item {{ active_class('page-coming-soon-simple') }}"
                                                href="/page-coming-soon-simple">Coming Soon: Simple</a>
                                            <a class="dropdown-item {{ active_class('page-error-404') }}"
                                                href="/page-error-404">Error 404</a>
                                            <a class="dropdown-item {{ active_class('page-terms') }}"
                                                href="/page-terms">Terms & Conditions</a>
                                            <a class="dropdown-item {{ active_class('page-privacy') }}"
                                                href="/page-privacy">Privacy & Policy</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </li>
                        <!-- End Pages -->

                        <!-- Blog -->
                        <li class="hs-has-mega-menu nav-item"
                            data-hs-mega-menu-item-options='{"desktop": {"maxWidth": "50rem"}}'>
                            <a id="blogMegaMenu" class="hs-mega-menu-invoker nav-link dropdown-toggle" href="#"
                                role="button" aria-expanded="false">Blog</a>

                            <div class="hs-mega-menu dropdown-menu" aria-labelledby="blogMegaMenu"
                                style="min-width: 12rem;">
                                <div class="row">
                                    <div class="col-lg d-none d-lg-block">
                                        <div class="bg-light rounded-3 h-100 p-4">
                                            <span class="d-block fs-4 fw-bold text-dark mb-3">Latest from the
                                                Blog</span>

                                            <div class="row">
                                                <div class="col-md-6 mb-3 mb-md-0">
                                                    <a class="d-block {{ active_class('documentation/index') }}"
                                                        href="/documentation/index">
                                                        <img class="img-fluid rounded-2 mb-2"
                                                            src="assets/svg/components/card-1.svg"
                                                            alt="Image Description">

                                                        <span
                                                            class="fs-4 fw-medium text-dark text-inherit">Documentation</span>
                                                        <p class="fs-6 text-body">Development guides for building
                                                            projects with Unify</p>
                                                        <span class="link link-pointer">Learn more</span>
                                                    </a>
                                                </div>

                                                <div class="col-md-6">
                                                    <a class="d-block {{ active_class('snippets/index') }}"
                                                        href="/snippets/index">
                                                        <img class="img-fluid rounded-2 mb-2"
                                                            src="assets/svg/components/card-2.svg"
                                                            alt="Image Description">

                                                        <span
                                                            class="fs-4 fw-medium text-dark text-inherit">Snippets</span>
                                                        <p class="fs-6 text-body">Move quickly with copy-to-clipboard
                                                            feature</p>
                                                        <span class="link link-pointer">Learn more</span>
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-lg-4">
                                        <div class="navbar-dropdown-menu-inner">
                                            <span class="dropdown-header">Classic</span>
                                            <a class="dropdown-item {{ active_class('blog-modern') }}"
                                                href="/blog-modern">Modern <span
                                                    class="badge text-primary">New</span></a>
                                            <a class="dropdown-item {{ active_class('blog-grid') }}"
                                                href="/blog-grid">Grid</a>
                                            <a class="dropdown-item {{ active_class('blog-list') }}"
                                                href="/blog-list">List</a>
                                            <a class="dropdown-item {{ active_class('blog-article') }}"
                                                href="/blog-article">Article <span
                                                    class="badge text-primary">New</span></a>
                                            <a class="dropdown-item {{ active_class('blog-author-profile') }}"
                                                href="/blog-author-profile">Author Profile</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </li>
                        <!-- End Blog -->

                        <!-- Docs -->
                        <li class="hs-has-mega-menu nav-item"
                            data-hs-mega-menu-item-options='{"desktop": {"maxWidth": "20rem"}}'>
                            <a id="docsMegaMenu" class="hs-mega-menu-invoker nav-link dropdown-toggle" href="#"
                                role="button" aria-expanded="false">Docs</a>

                            <div class="hs-mega-menu hs-position-right-fix dropdown-menu"
                                aria-labelledby="docsMegaMenu" style="min-width: 20rem;">
                                <a class="navbar-dropdown-menu-media-link {{ active_class('documentation/index') }}"
                                    href="/documentation/index">
                                    <div class="d-flex">
                                        <div class="flex-shrink-0">
                                            <i class="bi-file-earmark-text fs-2 text-dark"></i>
                                        </div>
                                        <div class="flex-grow-1 ms-3">
                                            <span class="navbar-dropdown-menu-media-title">Documentation <span
                                                    class="badge badge-sm bg-primary rounded-pill ms-1">v3.2.1</span></span>
                                            <p class="navbar-dropdown-menu-media-desc">Development guides for building
                                                projects with Unify</p>
                                        </div>
                                    </div>
                                </a>

                                <div class="dropdown-divider"></div>

                                <a class="navbar-dropdown-menu-media-link {{ active_class('snippets/index') }}"
                                    href="/snippets/index">
                                    <div class="d-flex">
                                        <div class="flex-shrink-0">
                                            <i class="bi-layers fs-2 text-dark"></i>
                                        </div>
                                        <div class="flex-grow-1 ms-3">
                                            <span class="navbar-dropdown-menu-media-title">Snippets</span>
                                            <p class="navbar-dropdown-menu-media-desc">Move quickly with
                                                copy-to-clipboard feature</p>
                                        </div>
                                    </div>
                                </a>
                            </div>
                        </li>
                        <!-- End Docs -->

                        <!-- Log in -->
                        <li class="nav-item ms-lg-auto">
                            <a class="btn btn-ghost-dark me-2 me-lg-0 {{ active_class('page-login') }}"
                                href="/page-login">Log in</a>
                            <a class="btn btn-dark d-lg-none {{ active_class('page-signup') }}"
                                href="/page-signup">Sign up</a>
                        </li>
                        <!-- End Log in -->

                        <!-- Sign up -->
                        <li class="nav-item">
                            <a class="btn btn-dark d-none d-lg-inline-block {{ active_class('page-signup') }}"
                                href="/page-signup">Sign up</a>
                        </li>
                        <!-- End Sign up -->
                    </ul>
                </div>
            </div>
        </nav>
    </div>
</header>
