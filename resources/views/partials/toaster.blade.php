@if(session()->has('success'))
<div class="alert alert-success alert-dismissible" role="alert">
    {{ session()->get('success') }}
    <button type="button" class="btn-close shadow-none" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
@endif

@if(session()->has('error'))
<div class="alert alert-danger alert-dismissible" role="alert">
    {{ session()->get('error') }}
    <button type="button" class="btn-close shadow-none" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
@endif
@if(isset($status) && !empty($status) && $status=='success')
<div class="alert alert-success alert-dismissible" role="alert">
    {{ $message_text }}
    <button type="button" class="btn-close shadow-none" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
@endif

@if(isset($status) && !empty($status) && $status=='error')
<div class="alert alert-danger alert-dismissible" role="alert">
    {{ $message_text }}
    <button type="button" class="btn-close shadow-none" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
@endif
@if($errors->any())
<div class="alert alert-danger alert-dismissible" role="alert">
    {{ session()->get('error') }}Fields are required!
    <button type="button" class="btn-close shadow-none" data-bs-dismiss="alert" aria-label="Close"></button>
</div>

@endif

<script>
    setTimeout(() => {
        let toasts = document.querySelectorAll('.alert');

        toasts.forEach((toast) => {
            toast.style.transition = "opacity 0.5s";
            toast.style.opacity = "0";

            setTimeout(() => toast.remove(), 600);
        });

    }, 3000);
</script>