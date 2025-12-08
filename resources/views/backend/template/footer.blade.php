<style>
    body {
        font-family: Arial, Helvetica, sans-serif;
    }

    * {
        box-sizing: border-box;
    }

    /* Button used to open the chat form - fixed at the bottom of the page */
    .open-button {
        background-color: #ed6b75;
        color: white;
        padding: 5px 20px;
        border: none;
        cursor: pointer;
        opacity: 0.8;
        position: fixed;
        bottom: 33px;
        right: 55px;
        width: 120px;
    }

    /* The popup chat - hidden by default */
    .chat-popup {
        display: none;
        position: fixed;
        bottom: 0;
        right: 15px;
        border: 3px solid #f1f1f1;
        z-index: 9;
    }

    /* Add styles to the form container */
    .form-container {
        max-width: 300px;
        padding: 10px;
        background-color: white;
    }

    /* Full-width textarea */
    .form-container textarea {
        width: 100%;
        padding: 15px;
        margin: 5px 0 22px 0;
        border: none;
        background: #f1f1f1;
        resize: none;
        min-height: 100px;
    }

    /* When the textarea gets focus, do something */
    .form-container textarea:focus {
        background-color: #ddd;
        outline: none;
    }

    /* Set a style for the submit/send button */
    .form-container .btn {
        background-color: #04AA6D;
        color: white;
        padding: 16px 20px;
        border: none;
        cursor: pointer;
        width: 100%;
        margin-bottom: 10px;
        opacity: 0.8;
    }

    /* Add a red background color to the cancel button */
    .form-container .cancel {
        background-color: red;
    }

    /* Add some hover effects to buttons */
    .form-container .btn:hover,
    .open-button:hover {
        opacity: 1;
    }

    .notelist {
        padding: 5px;
        background-color: #bb9a9a;
        color: #FFFFFF;
        inline-size: 300px;
        overflow-wrap: break-word;
        height: 200px;
        overflow: hidden;
        overflow-y: scroll;
    }

    .readmore {
        color: #FFFFFF;
        font-weight: bold;
    }
</style>
<?php
use App\Libraries\Globallibrary;
$globalObj = new Globallibrary();
$max_order_no = $globalObj->maxShortingNo('tbl_note');

$limit = 5;
use App\Models\Note;
$noteObj = new Note();
$datas['note_date'] = 7;
$note = $noteObj->noteListing($limit, $datas);
?>
@if (isset(Auth::user()->id) ? in_array(Auth::user()->role_id, [1, 2, 6, 7, 8]) : '')
    <button class="open-button" onclick="openForm()">Note</button>
    <div class="chat-popup" id="myForm">
        <ul class="notelist">
            @if (isset($note) && !empty($note))
                @foreach ($note as $val)
                    <li><strong>{{ $val->add_by ?? '' }}
                            ({{ \App\Libraries\Globallibrary::dateFormat_DMjGia_smallAMPMs_Format($val->created_at) }})
                            - </strong>{{ $val->title ?? '' }}</li>
                    <hr>
                @endforeach
            @endif

            <li><a href="{{ url(ADMIN . '/note?note_date=7') }}" class="readmore">Read more</a></li>
        </ul>
        {!! Form::open([
            'url' => url(ADMIN . '/note/add'),
            'class' => 'form-container',
            'id' => 'note',
            'method' => 'post',
        ]) !!}
        <label for="title"><b>Note</b></label>
        <textarea placeholder="Type your note.." name="title" required></textarea>
        <input type="hidden" name="display_order" value="{{ $noteSel->display_order ?? $max_order_no }}" />
        <input type="hidden" name="status" value="1" />
        <button type="submit" class="btn">Submit</button>
        <button type="button" class="btn cancel" onclick="closeForm()">Close</button>
        {!! Form::close() !!}
    </div>
@endif

<script>
    function openForm() {
        document.getElementById("myForm").style.display = "block";
    }

    function closeForm() {
        document.getElementById("myForm").style.display = "none";
    }
</script>
<div class="page-footer">
    <div class="page-footer-inner"> &copy; Momento jP 2022 - <?php echo date('Y'); ?>
    </div>
    <div class="scroll-to-top">
        <i class="icon-arrow-up"></i>
    </div>
</div>
<!--[if lt IE 9]>
<script src="{{ asset('backend_assets/global/plugins/respond.min.js') }}"></script>
<script src="{{ asset('backend_assets/global/plugins/excanvas.min.js') }}"></script>
<![endif]-->
<script src="{{ asset('backend_assets/global/plugins/bootstrap/js/bootstrap.min.js') }}" type="text/javascript">
</script>
<script src="{{ asset('backend_assets/global/plugins/js.cookie.min.js') }}" type="text/javascript"></script>
<script src="{{ asset('backend_assets/global/plugins/jquery-slimscroll/jquery.slimscroll.min.js') }}"
    type="text/javascript"></script>
<script src="{{ asset('backend_assets/global/plugins/uniform/jquery.uniform.min.js') }}" type="text/javascript">
</script>
<script src="{{ asset('backend_assets/global/scripts/app.min.js') }}" type="text/javascript"></script>
<script src="{{ asset('layouts/layout/scripts/layout.min.js') }}" type="text/javascript"></script>
<script language="JavaScript">
    $(document).ready(function() {
        $('[data-toggle="tooltip"]').tooltip();
    });
</script>
<script type="text/javascript">
    function display_ct() {
        var x = new Date();
        var ampm = x.getHours() >= 12 ? ' PM' : ' AM';
        x1 = " - " + x.getHours() + ":" + x.getMinutes() + ":" + x.getSeconds() + ampm;
        document.getElementById('dtsc').innerHTML = x1;
        display_c();
    }

    function display_c() {
        var refresh = 1000; // Refresh rate in milli seconds
        mytime = setTimeout('display_ct()', refresh)
    }
    //    display_c();
</script>
@yield('script')
@yield('sub_script')
</body>

</html>
