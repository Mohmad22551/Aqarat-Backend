@if (auth()->user()->two_factor_secret)
    <div>
        {!! auth()->user()->twoFactorQrCodeSvg() !!}
    </div>
@endif
@if (auth()->user()->two_factor_recovery_codes)
    @foreach (json_decode(auth()->user()->two_factor_recovery_codes, true) ?? [] as $code)
        <div>{{ $code }}</div>
    @endforeach
@endif