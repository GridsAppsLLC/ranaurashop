@extends(route_prefix().'admin.admin-master')
@section('title') {{__('License Settings')}} @endsection

@section('content')

<x-landlord-error-msg/>
<x-landlord-flash-msg/>

<div class="bg-surface rounded-xl shadow-main border border-main mb-6">
    <div class="px-4 sm:px-6 py-4 border-b border-main rounded-t-xl flex items-center justify-between flex-wrap gap-3">
        <div class="flex items-center gap-3">
            <div class="w-9 h-9 rounded-lg bg-primary-soft flex items-center justify-center flex-shrink-0">
                <i class="las la-key text-primary text-base"></i>
            </div>
            <div>
                <h3 class="text-sm font-bold text-dark font-urbanist">{{__('License Settings')}}</h3>
                <p class="text-xs text-muted">{{__('Manage your application license')}}</p>
            </div>
        </div>
        <button type="button" onclick="openModal('licenseRequestModal')"
                class="inline-flex items-center gap-1.5 px-4 py-2 rounded-lg bg-info text-white text-xs font-semibold hover:opacity-90 transition">
            <i class="las la-envelope"></i>
            {{__('Get License Key')}}
        </button>
    </div>

    <div class="px-4 sm:px-6 py-5">
        @if('verified' == get_static_option('item_license_status'))
            <div class="bg-emerald-50 border border-emerald-200 rounded-xl px-4 py-3 mb-5 flex items-start gap-2">
                <i class="las la-check-circle text-emerald-500 text-lg mt-0.5 flex-shrink-0"></i>
                <p class="text-xs text-emerald-700 font-semibold">{{__('Your Application is Registered')}}</p>
            </div>
        @endif

        <form action="{{route(route_prefix().'admin.general.license.settings')}}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="space-y-5">
                <div>
                    <label class="lnd-label">{{__('License Key')}}</label>
                    <input type="text" name="site_license_key" class="lnd-input" value="{{get_static_option('site_license_key')}}">
                    <p class="text-xs text-muted mt-1.5">{{__('Enter license key, which you get in your email after verify your license while install or you can get your license by click on "Get License Key", then system will send you a license code into your email, check your email inbox and spam folder as well.')}}</p>
                </div>

                <div>
                    <label class="lnd-label">{{__('Envato Username')}}</label>
                    <input type="text" class="lnd-input" name="envato_username" value="{{get_static_option('license_username')}}">
                </div>
            </div>

            <div class="pt-4 mt-5 border-t border-main">
                <button type="submit"
                        class="inline-flex items-center gap-1.5 px-5 py-2.5 rounded-xl bg-primary text-white text-sm font-semibold hover:opacity-90 transition">
                    <i class="las la-save"></i> {{__('Submit Information')}}
                </button>
            </div>
        </form>
    </div>
</div>

{{-- License Request Modal --}}
<div class="cm-modal-backdrop" id="licenseRequestModal_backdrop"></div>
<div class="cm-modal" id="licenseRequestModal">
    <div class="cm-modal-dialog">
        <div class="cm-modal-header">
            <h4 class="cm-modal-title"><i class="las la-envelope text-primary"></i> {{__('Request License Key')}}</h4>
            <button type="button" class="cm-modal-close" onclick="closeModal('licenseRequestModal')"><i class="las la-times"></i></button>
        </div>
        <form action="{{route('landlord.admin.general.license.key.generate')}}" method="post" enctype="multipart/form-data">
            @csrf
            <div class="cm-modal-body space-y-4">
                <div>
                    <label class="lnd-label">{{__('Your Email')}}</label>
                    <input type="email" class="lnd-input" name="email" value="{{get_static_option('license_email')}}">
                    <p class="text-xs text-muted mt-1.5">{{__("Make sure you have given valid email, we will send you license key for enable one click update. We'll email you script updates - no spam, just the good stuff!")}}</p>
                </div>
                <div>
                    <label class="lnd-label">{{__('Envato Username')}}</label>
                    <input type="text" class="lnd-input" name="envato_username" value="{{get_static_option('license_username')}}">
                </div>
                <div>
                    <label class="lnd-label">{{__('Envato Purchase Code')}}</label>
                    <input type="text" class="lnd-input" name="envato_purchase_code" value="{{get_static_option('license_purchase_code')}}">
                    <p class="text-xs text-muted mt-1.5">{{__('Follow this article to know how you will get your envato purchase code for this script')}}
                        <a href="https://xgenious.com/where-can-i-find-my-purchase-code-at-codecanyon/" target="_blank" class="text-primary hover:underline">{{__('How to get envato purchase code')}}</a>
                    </p>
                </div>
            </div>
            <div class="cm-modal-footer">
                <button type="button" onclick="closeModal('licenseRequestModal')"
                        class="px-4 py-2 rounded-lg border border-main text-xs font-semibold text-muted hover:text-dark transition">{{__('Close')}}</button>
                <button type="submit"
                        class="inline-flex items-center gap-1.5 px-5 py-2 rounded-lg bg-primary text-white text-xs font-semibold hover:opacity-90 transition">
                    <i class="las la-paper-plane"></i> {{__('Submit')}}
                </button>
            </div>
        </form>
    </div>
</div>

@endsection

@section('scripts')
    <script>
        function openModal(id) {
            document.getElementById(id).classList.add('active');
            document.getElementById(id + '_backdrop').classList.add('active');
        }
        function closeModal(id) {
            document.getElementById(id).classList.remove('active');
            document.getElementById(id + '_backdrop').classList.remove('active');
        }
        document.querySelectorAll('.cm-modal-backdrop').forEach(el => {
            el.addEventListener('click', () => {
                el.classList.remove('active');
                let modalId = el.id.replace('_backdrop', '');
                document.getElementById(modalId)?.classList.remove('active');
            });
        });
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                document.querySelectorAll('.cm-modal.active').forEach(m => {
                    m.classList.remove('active');
                    document.getElementById(m.id + '_backdrop')?.classList.remove('active');
                });
            }
        });
    </script>
@endsection
