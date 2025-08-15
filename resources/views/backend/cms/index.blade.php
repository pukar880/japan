@extends('backend.template.main_template')
@section('site_title')<title>{{ $title ?? config('app.name') }}</title>@endsection
@section('css')
        <!-- BEGIN PAGE LEVEL PLUGINS -->
<link href="{{url(RESOURCES_BACK_ASSETS.'/global/plugins/datatables/datatables.min.css')}}" rel="stylesheet"
      type="text/css"/>
<link href="{{url(RESOURCES_BACK_ASSETS.'/global/plugins/datatables/plugins/bootstrap/datatables.bootstrap.css')}}"
      rel="stylesheet"
      type="text/css"/>
<link href="{{url(RESOURCES_BACK_ASSETS.'/layouts/layout/css/bootstrap-lightbox.min.css')}}" rel="stylesheet"
      type="text/css"/>
<!-- END PAGE LEVEL PLUGINS -->
@include('backend.cms.datatable_custom_style')
@endsection

@section('left-button')
    <div class="table-toolbar">
        <div class="row">
            <div class="col-md-6">
                <div class="btn-group">
                    {{-- <a href="{{ url(ADMIN.'/cms/add') }}" class="btn green btn-sm btn-outline sbold">
                        <i class="icon-plus"></i> Add New </a> --}}
                        <a href="javascript:void(0);">&nbsp;</a>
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

@section('content')
    <div class="row">
        <div class="col-md-12">
            <!-- BEGIN EXAMPLE TABLE PORTLET-->
            <div class="portlet light bordered">
                <div class="portlet-title">
                    <div class="caption font-dark">
                        <i class="icon-list font-dark"></i>
                        <span class="caption-subject bold uppercase"> {{$title ?? ''}}</span>
                    </div>
                    <div class="tools">
                        <a href="javascript:;" class="reload" id="btnRefresh" data-original-title="" title=""> </a>
                    </div>
                    <div class="actions">
                        <a class="btn btn-transparent dark btn-outline btn-circle btn-sm active"
                           href="{{ URL::previous() }}"><i class="icon-action-undo"></i> Back </a>
                    </div>
                </div>
                <div class="portlet-body">
                    <div class="table-toolbar">
                        <div class="row">
                            <div class="col-md-6">
                                {{--<div class="btn-group">--}}
                                {{--<a href="{{ url(ADMIN.'/cms/add') }}" class="btn green btn-sm btn-outline sbold">--}}
                                {{--<i class="icon-plus"></i> Add New </a>--}}
                                {{--</div>--}}
                            </div>
                            {{--<div class="col-md-6">--}}
                            {{--<div class="btn-group pull-right">--}}
                            {{--<button class="btn green  btn-outline dropdown-toggle" data-toggle="dropdown">Tools--}}
                            {{--<i class="fa fa-angle-down"></i>--}}
                            {{--</button>--}}
                            {{--<ul class="dropdown-menu pull-right">--}}
                            {{--<li>--}}
                            {{--<a href="javascript:;">--}}
                            {{--<i class="fa fa-print"></i> Print </a>--}}
                            {{--</li>--}}
                            {{--<li>--}}
                            {{--<a href="javascript:;">--}}
                            {{--<i class="fa fa-file-pdf-o"></i> Save as PDF </a>--}}
                            {{--</li>--}}
                            {{--<li>--}}
                            {{--<a href="javascript:;">--}}
                            {{--<i class="fa fa-file-excel-o"></i> Export to Excel </a>--}}
                            {{--</li>--}}
                            {{--</ul>--}}
                            {{--</div>--}}
                            {{--</div>--}}
                        </div>
                    </div>
                    <hr>
                    <table class="table table-striped table-bordered table-hover table-checkable order-column"
                           id="data-table">
                        <thead>
                        <tr>
                            <th> Share Image</th>
                            <th> Title</th>
                            <th> Description</th>
                            <th style="width: 45px;"> Action</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($cms as $val)
                            <tr id="tr_{{ $val->id }}">
                                <td>
                                    <div class="fileinput-new thumbnail"
                                         style="width: 50px; text-align: center;">
                                        <?php
                                        $myfile = (isset($val->seo_image)) ? $val->seo_image : '';
//                                        $data = getimagesize($myfile);
                                        ?>
                                        {{--<span class="img_size">Image Size : {{$data[0] }} x {{$data[1] }}</span>--}}
                                        @if (File::exists($myfile))
                                            <a data-toggle="lightbox" href="#demoLightbox_{{$val->id}}"><img
                                                        src="{!! url($myfile) !!}" alt="{{$val->title ?? '' }}"
                                                        title="{{$val->title ?? '' }}" class="img-responsive"/></a>
                                            <div id="demoLightbox_{{$val->id}}" class="lightbox fade" tabindex="-1"
                                                 role="dialog" aria-hidden="true">
                                                <div class="lightbox-dialog">
                                                    <div class="lightbox-content">
                                                        <img src="{!! url($myfile) !!}">
                                                        <div class="lightbox-caption">
                                                            {{$val->title ?? '' }}
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        @else
                                            <img src="{{ url(DEFAULT_IMAGE)}}" class="img-responsive" alt=""/>
                                        @endif

                                    </div>
                                </td>
                                <td> <a href="{{ url(ADMIN.'/cms/edit/'.$val->id) }}">{{$val->title ?? '' }}</a> </td>
                                <td><?php $description = strip_tags(html_entity_decode($val->description));
                                    if (strlen($description) > 30) {
                                        echo substr($description, 0, 40) . "....";
                                    } else {
                                        echo $description;
                                    }
                                    ?></td>
                                <td>
                                    <div class="btn-group pull-right">
                                        <button class="btn green  btn-outline dropdown-toggle"
                                                data-toggle="dropdown">
                                            Actions
                                            <i class="fa fa-angle-down"></i>
                                        </button>
                                        <ul class="dropdown-menu pull-right">

                                            <li>
                                                <a href="{{ url(ADMIN.'/cms/edit/'.$val->id) }}">
                                                    <i class="fa fa-edit"></i> Edit </a>
                                            </li>
                                            {{--<li><a href="#confirmDelete" data-ids="{{ $val->id }}"--}}
                                            {{--data-user="{{ $val->title ?? '' }}" data-rel="delete"--}}
                                            {{--data-toggle="modal"--}}
                                            {{--data-title="Delete {{ $val->title ?? 'CMS' }}"--}}
                                            {{--data-message='Are you sure you want to delete this row ?'>--}}
                                            {{--<i class="fa fa-trash"></i> Delete </a>--}}
                                            {{--</li>--}}
                                        </ul>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                    @include('backend.cms.record_info_display')
                    @include('backend.cms.pagination')
                </div>
            </div>
            <!-- END EXAMPLE TABLE PORTLET-->
        </div>
    </div>


    @include('backend.cms.ajax_confirm_delete_modal')
    @include('backend.cms.ajax_confirm_status_change_modal')


    @endsection

    @section('script')
            <!-- BEGIN PAGE LEVEL PLUGINS -->
    <script src="{{url(RESOURCES_BACK_ASSETS.'/global/scripts/datatable.js')}}" type="text/javascript"></script>
    <script src="{{url(RESOURCES_BACK_ASSETS.'/global/plugins/datatables/datatables.min.js')}}"
            type="text/javascript"></script>
    <script src="{{url(RESOURCES_BACK_ASSETS.'/global/plugins/datatables/plugins/bootstrap/datatables.bootstrap.js')}}"
            type="text/javascript"></script>
    <!-- END PAGE LEVEL PLUGINS -->
    <!-- BEGIN PAGE LEVEL SCRIPTS -->
    <script src="{{url(RESOURCES_BACK_ASSETS.'/pages/scripts/table-datatables-fixedheader.min.js')}}"
            type="text/javascript"></script>
    <!-- END PAGE LEVEL SCRIPTS -->
    <script src="{{url('resources/views/backend/cms/ajax.js')}}" type="text/javascript"></script>
{{--    <script src="{{url('resources/views/backend/cms/table-datatables-managed.min.js')}}" type="text/javascript"></script>--}}
    @include('backend.cms.table-datatables-managed-min-js')
    <script src="{{url(RESOURCES_BACK_ASSETS.'/layouts/layout/scripts/bootstrap-lightbox.min.js')}}"
            type="text/javascript"></script>
    <script>
        $("#btnRefresh").click(function () {
//            $('#data-table').DataTable().ajax.reload();
            $(".portlet-body").load(location.href + " .portlet-body", "");
            $(".page-toolbar").load(location.href + " .page-toolbar", "");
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
            location.href = js_base_url + "/cms/list?limit=" + val;
        }
    </script>
@endsection
