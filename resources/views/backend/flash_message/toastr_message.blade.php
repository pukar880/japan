<?php
$positionsClass = \App\Libraries\Globallibrary::toastrDefaultPosition(1);
?>
<input type="hidden" name="my_positions" id="positions" value="{{$positionsClass}}"/>
<script>
    var positionsClass = '{{$positionsClass}}';
    toastr.options = {
        "closeButton": true,
        "debug": false,
        "positionClass": $("#positions").val(),
        "preventDuplicates": true,
        "hideDuration": "1000",
        "fadeIn": 500,
        "fadeOut": 50,
        "timeOut": "3000",
        "extendedTimeOut": "1000",
        "showEasing": "swing",
        "hideEasing": "linear",
        "showMethod": "fadeIn",
        "hideMethod": "fadeOut"
    };
    @if (Session::get('action_info') == 'success')
        toastr.success('{!!Session::get('message_info')!!}', '{!!Session::get('message_title')!!}');
    @elseif(Session::get('action_info') == 'error')
        toastr.error('{!!Session::get('message_info')!!}','{!!Session::get('message_title')!!}');
    @elseif(Session::get('action_info') == 'warning')
        toastr.warning('{!!Session::get('message_info')!!}','{!!Session::get('message_title')!!}');
    @else
    @endif

    @if (isset($_SESSION['action_info']) && $_SESSION['action_info'] == 'success')
        toastr.success('{!!$_SESSION['message_info']!!}', '{!!$_SESSION['message_title']!!}');
    @elseif(isset($_SESSION['action_info']) && $_SESSION['action_info'] == 'error')
        toastr.error('{!!$_SESSION['message_info']!!}','{!!$_SESSION['message_title']!!}');
    @elseif(isset($_SESSION['action_info']) && $_SESSION['action_info'] == 'warning')
        toastr.warning('{!!$_SESSION['message_info']!!}','{!!$_SESSION['message_title']!!}');
    @else
    @endif    
</script>
<?php
    unset($_SESSION['action_info']);
    unset($_SESSION['message_title']);
    unset($_SESSION['message_info']);
?>
