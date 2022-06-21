<div class="header">
    <div class="center">
        <div class="logo">
            <a href="{{ url('dropin') }}">
                <img src="{{ asset('frontend/images/logo.jpg') }}" alt="Logo" />
            </a>
        </div>
        <div class="menu">
            <div class="nav-menu">
                <button class="mobile-toggle"></button>
                <ul class="elementor-nav-menu">
                    <li><a href="https://testcenter.nu/om-vara-tester">Om Våra Tester</a></li>
                    <li><a href="https://testcenter.nu/vanliga-fragor">Vanliga Frågor</a></li>
                    <li><a href="https://shop.testcenter.nu">Köp Hemtest</a></li>
                    <li><a href="javascript:void(0);">Kontakta oss</a></li>
                    <li><a href="https://testcenter.nu/foretag">Företag</a></li>
                    <li>
                        <a href="javascript:;" data-bs-toggle="collapse" data-bs-target="#MenuCollapse" aria-expanded="false" aria-controls="MenuCollapse">Dropin</a>
                        @php
                        $testCenters = \App\Models\TestCenter::where('provider_id', '>', 0)
                        ->where('center_type', 1)
                        ->whereNotIn('id', [18])
                        ->get();
                        @endphp
                        @if ($testCenters)
                        <ul class="collapse" id="MenuCollapse">
                            @foreach ($testCenters as $k => $testCenter)
                            <li>
                                <a href="{{ url('dropin/' . $testCenter->slug) }}">{{ $testCenter->test_center_name }}</a>
                            </li>
                            @endforeach
                        </ul>
                        @endif
                    </li>
                </ul>
            </div>
            <div class="header-booking">
                <a href="https://testcenter.nu/boka-tid" class="booking-btn">Boka Nu</a>
            </div>
        </div>
    </div>
</div>

<script type="text/javascript">
    $(document).ready(function() {
        $('.mobile-toggle').on('click', function() {
            $('.mobile-toggle').toggleClass('is-clicked');
            if ($('.elementor-nav-menu').hasClass('show')) {
                $('.elementor-nav-menu').removeClass('show');
            } else {
                $('.elementor-nav-menu').addClass('show');
            }
        });
    });
</script>