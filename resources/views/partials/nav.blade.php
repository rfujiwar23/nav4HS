<header class="site-header">
  <div class="site-header__inner">
    <a href="{{ route('home') }}" class="logo">
      <span>SP</span>
    </a>

    <nav id="site-nav" class="site-nav" aria-label="Primary">
      <a href="{{ route('home') }}" @class(['site-nav__link', 'is-active' => request()->routeIs('home')]) @if(request()->routeIs('home')) aria-current="page" @endif>Home</a>
      <a href="{{ route('about') }}" @class(['site-nav__link', 'is-active' => request()->routeIs('about')]) @if(request()->routeIs('about')) aria-current="page" @endif>About</a>
      <a href="{{ route('products') }}" @class(['site-nav__link', 'is-active' => request()->routeIs('products')]) @if(request()->routeIs('product')) aria-current="page" @endif>Products</a>
      <a href="{{ route('contact') }}" @class(['site-nav__link', 'is-active' => request()->routeIs('contact')]) @if(request()->routeIs('contact')) aria-current="page" @endif>Contact</a>
    </nav>

    <button
      type="button"
      class="nav-toggle"
      aria-expanded="false"
      aria-controls="site-nav"
      aria-label="Toggle navigation menu"
    >
      <span class="nav-toggle__bar"></span>
      <span class="nav-toggle__bar"></span>
      <span class="nav-toggle__bar"></span>
    </button>
  </div>
</header>

<div class="nav-backdrop" data-nav-backdrop hidden></div>