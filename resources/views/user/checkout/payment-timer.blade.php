@if($order->payment_expires_at)
@push('scripts')
<script>
{
    const timer = document.getElementById('timer');
    const deadline = Date.now() + Number(timer.dataset.seconds) * 1000;
    const cancelForm = document.getElementById('cancelPaymentForm');

    function updateTimer() {
        const remaining = Math.max(0, Math.ceil((deadline - Date.now()) / 1000));
        const minutes = String(Math.floor(remaining / 60)).padStart(2, '0');
        const seconds = String(remaining % 60).padStart(2, '0');
        timer.textContent = minutes + ':' + seconds;
        if (remaining === 0) {
            // Reload so the server can expire the reservation or show a completed payment.
            window.location.assign(cancelForm.dataset.expiryUrl);
        } else {
            setTimeout(updateTimer, 250);
        }
    }

    updateTimer();
}
</script>
@endpush
@endif
