@extends('backend.master')

@section('title', 'SAML Settings')

@push('style')
<style>
    body { background-color: #f7f8fa; }
    .saml-card { border-radius: 12px; box-shadow: 0 3px 15px rgba(0,0,0,0.08); padding: 20px; }
    .saml-card .card-header {
        background: linear-gradient(90deg,#2c3e50,#4b6584);
        color:#fff;
        font-weight:bold;
        text-align:center;
        border-radius:12px 12px 0 0;
        font-size:1rem;
        padding:10px 0;
        position: relative;
    }
    .form-label { font-weight: 500; }
    .btn-submit { border-radius:8px; font-size:1rem; padding:0.5rem 1rem; }
    .btn-download {
        position: absolute;
        top: 10px;
        right: 20px;
        font-size: 0.9rem;
        padding: 0.3rem 0.8rem;
    }
    textarea.form-control { font-size: 0.9rem; }
    </style>
    @endpush

            @section('content')
            <div class="app-content content">
                <div class="row justify-content-center mt-4">
                    <div class="col-lg-10">
                        <div class="card saml-card">
                            <div class="card-header">
                                <div class="card-header position-relative">
                <h4 class="m-0 text-left">SAML Configuration Settings</h4>
                <a href="{{ route('download.metadata') }}"
                class="btn btn-success"
                style="position: absolute; top: 10px; right: 20px;">
                Download Metadata
                </a>
            </div>

                </div>

                <div class="card-body">
                    <form action="{{ route('directory.update') }}" method="POST">
                        @csrf

                        @php
                            $samlKeys = [
                                'APP_URL'                  => 'Application URL',
                                'FRONTEND_URL'             => 'Frontend URL',
                                'SAML2_TEST_IDP_HOST'      => 'IDP Host',
                                'SAML2_TEST_IDP_ENTITYID'  => 'IDP Entity ID',
                                'SAML2_TEST_IDP_SSO_URL'   => 'SSO URL',
                                'SAML2_TEST_IDP_SLO_URL'   => 'SLO URL',
                                'SAML2_TEST_IDP_X509'      => 'X.509 Certificate',
                            ];

                            $envValues = [];
                            foreach ($samlKeys as $key => $label) {
                                // Read from config first, fallback to env
                                $envValues[$key] = config(strtolower(str_replace('_', '.', $key))) ?? env($key, '');
                            }
                        @endphp


                        @foreach($samlKeys as $envKey => $label)
                            <div class="row mb-3 align-items-center">
                                <label class="col-sm-4 col-form-label">{{ $label }}</label>
                                <div class="col-sm-8">
                                    @if($envKey === 'SAML2_TEST_IDP_X509')
                                        <textarea name="{{ $envKey }}" rows="5" class="form-control" placeholder="Paste your certificate here">{{ $envValues[$envKey] }}</textarea>
                                    @else
                                        <input type="text" name="{{ $envKey }}" class="form-control" value="{{ $envValues[$envKey] }}" required>
                                    @endif
                                </div>
                            </div>
                        @endforeach

                        <div class="text-end mt-3">
                            <button type="submit" class="btn btn-primary btn-submit">Save Settings</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
