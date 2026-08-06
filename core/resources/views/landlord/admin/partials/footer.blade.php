{{-- ===== OLD BOOTSTRAP FOOTER — commented out =====
<footer class="footer">
    <div class="container-fluid d-flex justify-content-between">
        <span class="text-muted d-block text-center text-sm-start d-sm-inline-block">
            {!! get_footer_copyright_text() !!}
        </span>
        <span class="float-none float-sm-end mt-1 mt-sm-0 text-end"> v-
            <strong>{{get_static_option_central('get_script_version')}}</strong></span>
    </div>
</footer>
</div>
</div>
</div>
===== END OLD BOOTSTRAP FOOTER ===== --}}

<!-- Footer -->
<footer class="border-t border-main px-4 sm:px-6 py-4 flex-shrink-0 bg-surface/60">
    <div class="flex flex-col sm:flex-row justify-between items-center gap-2 text-sm text-subtle">
        <span>{!! get_footer_copyright_text() !!}</span>
        <span>v-<strong class="text-main">{{get_static_option_central('get_script_version')}}</strong></span>
    </div>
</footer>

</div> {{-- end admin-content --}}
</div> {{-- end flex h-screen --}}

<!-- Scripts: keep all existing JS -->
<script src="{{asset('assets/landlord/admin/js/landlord.bundle.base.js')}}"></script>
{{--
<script src="{{asset('assets/landlord/admin/js/hoverable-collapse.js')}}"></script> --}}
{{--
<script src="{{asset('assets/landlord/admin/js/off-canvas.js')}}"></script> --}}
{{--
<script src="{{asset('assets/landlord/admin/js/misc.js')}}"></script> --}}
<script src="{{asset('assets/landlord/common/js/axios.min.js')}}"></script>
<script src="{{asset('assets/landlord/common/js/sweetalert2.js')}}"></script>
<script src="{{asset('assets/common/js/flatpickr.js')}}"></script>
<x-flatpicker.flatpickr-locale />
<script src="{{asset('assets/common/js/select2.min.js')}}"></script>
<script src="{{asset('assets/common/js/toastr.min.js')}}"></script>
<script src="{{asset('assets/common/js/tabler-iconpicker.js')}}"></script>
{{--
<script src="{{asset('assets/landlord/admin/js/jquery.nice-select.min.js')}}"></script> --}}

<script>
    window.SwalTranslations = {
        deleteTitle: '{{__("Are you sure?")}}',
        deleteText: '{{__("You would not be able to revert this item!")}}',
        confirmBtn: "{{__('Yes, Accept it!')}}",
        cancelBtn: "{{__('Cancel')}}"
    };
</script>
<script src="{{asset('assets/new-landlord/admin/js/ui-helpers.js')}}"></script>
<script src="{{asset('assets/new-landlord/admin/js/dropdown.js')}}"></script>
<script src="{{asset('assets/new-landlord/admin/js/app.js')}}"></script>

@yield('scripts')
</body>

</html>
