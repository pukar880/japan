<?php
use App\Libraries\Globallibrary;
$globalObj = new Globallibrary();
?>
@extends('backend.template.main_template')
@section('site_title')
    <title>{{ $title ?? config('app.name') }}</title>
@endsection
@section('css')
    <!-- BEGIN PAGE LEVEL PLUGINS -->
    <link href="{{ asset('backend_assets/global/plugins/datatables/datatables.min.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('backend_assets/global/plugins/datatables/plugins/bootstrap/datatables.bootstrap.css') }}"
        rel="stylesheet" type="text/css" />

    <link href="{{ asset('backend_assets/global/plugins/bootstrap-datepicker/css/bootstrap-datepicker3.min.css') }}"
        rel="stylesheet" type="text/css" />
    <link href="{{ asset('backend_assets/global/plugins/bootstrap-timepicker/css/bootstrap-timepicker.min.css') }}"
        rel="stylesheet" type="text/css" />
    @include('backend.note.datatable_custom_style')
    <!-- END PAGE LEVEL PLUGINS -->
@endsection

@section('left-button')
@endsection
@section('right-button')
    <span class="pullRight">
        <a class="btn green btn-sm btn-outline sbold" href="{{ URL::previous() }}"><i class="icon-action-undo"></i> Back
        </a>
    </span>
@endsection
@section('search-block')
@endsection
@section('content')
    <div class="row">
        <div class="col-md-12">
            <div class="portlet light portlet-fit bordered">
                <div class="portlet-title">
                    <div class="caption">
                        <i class="fa fa-wechat font-green"></i>
                        <span class="caption-subject bold font-green uppercase"> Note</span>
                    </div>
                </div>
                <div class="portlet-body">
                    <div class="timeline">
                        <!-- TIMELINE ITEM -->
                        @if (isset($note) && !empty($note))
                            @foreach ($note as $val)
                                <div class="timeline-item">
                                    <div class="timeline-badge">
                                        <?php $myfile = isset($val->image) ? $val->image : ''; ?>
                                        @if (File::exists($myfile))
                                            <img class="timeline-badge-userpic" src="{!! url($myfile) !!}">
                                        @else
                                            <img class="timeline-badge-userpic" src="{{ url(COMPANY_DEFAULT_IMAGE) }}">
                                        @endif
                                    </div>
                                    <div class="timeline-body">
                                        <div class="timeline-body-arrow"> </div>
                                        <div class="timeline-body-head">
                                            <div class="timeline-body-head-caption">
                                                <a href="javascript:;"
                                                    class="timeline-body-title font-blue-madison">{{ $val->add_by ?? '' }}</a>
                                                <span class="timeline-body-time font-grey-cascade">Replied at
                                                    {{ \App\Libraries\Globallibrary::dateFormat_DMjGia_smallAMPMs_Format($val->created_at) }}</span>
                                            </div>
                                        </div>
                                        <div class="timeline-body-content">
                                            <span class="font-grey-cascade"> {{ $val->title ?? '' }} </span>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        @endif
                        <!-- END TIMELINE ITEM -->
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection

@section('script')
    <script src="{{ asset('pages/apps/scripts/timeline.min.js') }}" type="text/javascript"></script>
    <script>
        $("#btnRefresh").click(function() {
            //            $('#data-table').DataTable().ajax.reload();
            //            $(".portlet-body").load(location.href + " .portlet-body", "");
            location.reload();
            toastr.success('Reloaded', '', positionsClass);
        });
    @endsection
