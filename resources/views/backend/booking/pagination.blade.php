<div style="float:right;margin-top: -22px;">
    {{ $booking->appends(Request::all())->render('pagination::bootstrap-4') }}
</div>
