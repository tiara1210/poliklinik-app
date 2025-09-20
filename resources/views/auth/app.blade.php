<div class="wrapper">
    @include('components.partials.sidebar')

    <div class="content-wrapper">
        @include('components.partials.header')
        {{ $slot }}
    </div>
    @include('components.partials.footer')
</div>