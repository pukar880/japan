<?php
use App\Libraries\Globallibrary;
$globalObj = new Globallibrary();
?>
@extends('backend.template.main_template')
@section('site_title')<title>{{ $title ?? config('app.name') }}</title>@endsection
@section('css')
        <!-- BEGIN PAGE LEVEL PLUGINS -->
<link href="{{url(RESOURCES_BACK_ASSETS.'/global/plugins/datatables/datatables.min.css')}}" rel="stylesheet" type="text/css"/>
<link href="{{url(RESOURCES_BACK_ASSETS.'/global/plugins/datatables/plugins/bootstrap/datatables.bootstrap.css')}}" rel="stylesheet"
      type="text/css"/>

<link href="{{url(RESOURCES_BACK_ASSETS.'/global/plugins/bootstrap-datepicker/css/bootstrap-datepicker3.min.css')}}"
      rel="stylesheet" type="text/css"/>
<link href="{{url(RESOURCES_BACK_ASSETS.'/global/plugins/bootstrap-timepicker/css/bootstrap-timepicker.min.css')}}"
      rel="stylesheet" type="text/css"/>
@include('backend.note.datatable_custom_style')
<!-- END PAGE LEVEL PLUGINS -->
@endsection

@section('left-button')
    <div class="table-toolbar">
        <div class="row">
            <div class="col-md-6">
                <div class="btn-group">
                    <a href="{{ url(ADMIN.'/note/add') }}" class="btn green btn-sm btn-outline sbold">
                        <i class="icon-plus"></i> Add New </a>
                </div>
            </div>
        </div>
    </div>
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
            <!-- BEGIN EXAMPLE TABLE PORTLET-->
            <div class="portlet light bordered">
                <div class="portlet-title">
                    <div class="caption font-dark">
                        <i class="icon-list font-dark"></i>
                        <span class="caption-subject bold uppercase"> {{$title ?? '' }}</span>
                    </div>
                    <div class="tools">
                        <a href="javascript:;" class="reload" id="btnRefresh" data-original-title="" title=""> </a>
                    </div>
                    <div class="actions pull-right">
                    </div>
                </div>
                {!! Form::open(['class'=>'form-horizontal','id'=>'note_list','method'=>'post']) !!}
                <div class="portlet-body">
                    <table class="table table-striped table-bordered table-hover table-checkable order-column" id="data-table">
                        <thead>
                        <tr>
                            <th> ID#</th>
                            <th> Created At</th>
                        </tr>
                        </thead>

                        <tbody>
                        @if(isset($dateLists) && !empty($dateLists))
                            @foreach($dateLists as $val)
                                <tr id="tr_{{ $val->id }}">
                                    <td> {{$val->id ?? '' }} </td>
                                    <td> <a href="{{ url(ADMIN.'/note?limit='.$limit.'&note_date=custom&note_date_from='.$val->created_date.'&note_date_to='.$val->created_date) }}">{{ $val->created_date }}</a></td>
                                </tr>
                            @endforeach
                        @endif

                        </tbody>

                    </table>
                    @include('backend.note.record_info_display_date_list')
                    @include('backend.note.pagination_date_list')
                </div>
                {!! Form::close() !!}
            </div>
            <!-- END EXAMPLE TABLE PORTLET-->
        </div>
    </div>
    @endsection

    @section('script')
            <!-- BEGIN PAGE LEVEL PLUGINS -->
    <script src="{{url(RESOURCES_BACK_ASSETS.'/global/scripts/datatable.js')}}" type="text/javascript"></script>
    <script src="{{url(RESOURCES_BACK_ASSETS.'/global/plugins/datatables/datatables.min.js')}}" type="text/javascript"></script>
    <script src="{{url(RESOURCES_BACK_ASSETS.'/global/plugins/datatables/plugins/bootstrap/datatables.bootstrap.js')}}"
            type="text/javascript"></script>
    
<script src="{{url(RESOURCES_BACK_ASSETS.'/global/plugins/bootstrap-datepicker/js/bootstrap-datepicker.min.js')}}" type="text/javascript"></script>
<script src="{{url(RESOURCES_BACK_ASSETS.'/pages/scripts/components-date-time-pickers.min.js')}}" type="text/javascript"></script>
<script src="{{url(RESOURCES_BACK_ASSETS.'/global/plugins/bootstrap-timepicker/js/bootstrap-timepicker.min.js')}}" type="text/javascript"></script>
    <!-- END PAGE LEVEL PLUGINS -->
    {{-- <script src="{{url('resources/views/backend/note/ajax.js')}}" type="text/javascript"></script> --}}
    <!-- BEGIN PAGE LEVEL SCRIPTS -->
    <script src="{{url(RESOURCES_BACK_ASSETS.'/pages/scripts/table-datatables-fixedheader.min.js')}}" type="text/javascript"></script>
    <!-- END PAGE LEVEL SCRIPTS -->
    @include('backend.note.table-datatables-date-managed-min-js')
    <script>
        $("#btnRefresh").click(function() {
//            $('#data-table').DataTable().ajax.reload();
//            $(".portlet-body").load(location.href + " .portlet-body", "");
            location.reload();
            toastr.success('Reloaded', '', positionsClass);
        });

        $(document).ready(function () {
            let html = '<select name="paginate" id="mypaginate" class="form-control input-sm input-xsmall input-inline" onchange="return optioncheck(this.value);">';
            @if(isset($page_limit) && !empty($page_limit))
                    @foreach($page_limit as $val)
                    html += '<option value="{{$val->limit_no}}" @if(isset($limit) && $limit==$val->limit_no) selected @endif>{{$val->limit_no}}</option>';
            @endforeach
                    @endif
                    html += '</select><span class="selectedItemsNumber btn btn-transparent dark btn-outline btn-sm active" style="display: none;"></span>';
            $('.dataTables_length').replaceWith(html);
        });
        function optioncheck(val) {
            location.href = js_base_url + "/note/date-list?limit=" + val;
        }
    </script>
@endsection
