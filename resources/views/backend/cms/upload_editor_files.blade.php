@extends('backend.template.main_template')
@section('css')
        <!-- BEGIN PAGE LEVEL PLUGINS -->
<link href="{{url(RESOURCES_BACK_ASSETS.'/global/plugins/datatables/datatables.min.css')}}" rel="stylesheet"
      type="text/css"/>
<link href="{{url(RESOURCES_BACK_ASSETS.'/global/plugins/datatables/plugins/bootstrap/datatables.bootstrap.css')}}"
      rel="stylesheet"
      type="text/css"/>
<link href="{{url(RESOURCES_BACK_ASSETS.'/layouts/layout/css/bootstrap-lightbox.min.css')}}" rel="stylesheet"
      type="text/css"/>

{{--<link href="{!! url(RESOURCES_BACK_ASSETS.'/global/plugins/jquery-file-upload/blueimp-gallery/blueimp-gallery.min.css') !!}"--}}
      {{--rel="stylesheet"/>--}}
{{--<link href="{!! url(RESOURCES_BACK_ASSETS.'/global/plugins/jquery-file-upload/css/jquery.fileupload.css') !!}" rel="stylesheet"/>--}}
{{--<link href="{!! url(RESOURCES_BACK_ASSETS.'/global/plugins/jquery-file-upload/css/jquery.fileupload-ui.css') !!}" rel="stylesheet"/>--}}

<!-- END PAGE LEVEL PLUGINS -->
@endsection

@section('left-button')
    <div class="table-toolbar">
        <div class="row">
            <div class="col-md-6">
                <div class="btn-group">
                    <a href="{{ url(ADMIN.'/cms/add') }}" class="btn green btn-sm btn-outline sbold">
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

@section('content')
    <div class="row">
        <div class="col-md-12">
            <!-- BEGIN EXAMPLE TABLE PORTLET-->
            <div class="portlet light bordered">
                <div class="portlet-title">
                    <div class="caption font-dark">
                        <i class="icon-list font-dark"></i>
                        <span class="caption-subject bold uppercase"> {{$title}}</span>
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
                    <table class="table table-striped table-bordered table-hover table-checkable order-column"
                           id="data-table">
                        <thead>
                        <tr>
                            <th> Image</th>
                            <th> Name</th>
                            {{--<th style="width: 45px;"> Action</th>--}}
                        </tr>
                        </thead>
                        <tbody>
                        <?php
                        $fileListing = array();
                        if (File::isDirectory("resources/uploads/upload_editor"))
                            $fileListing = File::allFiles("resources/uploads/upload_editor");
                                $i = 1;
                        ?>
                        @if(isset($fileListing) && count($fileListing) > 0)
                            @foreach($fileListing as $key=>$val)
                                <?php
                                $ext = $val->getExtension();
                                $filename = $val->getFilename();
                                $i = $key+1;
                                ?>
                            <tr id="tr_{{ $i }}">
                                <td>
                                    @if(isset($ext) && in_array($ext,['jpg','JPG','jpeg','JPEG','png','PNG','gif','GIF']))
                                    <div class="fileinput-new thumbnail" style="width: 50px; text-align: center;">
                                            <a data-toggle="lightbox" href="#demoLightbox_{{$i}}"><img
                                                        src="{{ url($val->getPathname()) }}" alt="" class="img-responsive"/></a>
                                            <div id="demoLightbox_{{$i}}" class="lightbox fade" tabindex="-1"
                                                 role="dialog" aria-hidden="true">
                                                <div class="lightbox-dialog">
                                                    <div class="lightbox-content">
                                                        <img src="{{ url($val->getPathname()) }}">
                                                        <div class="lightbox-caption">
                                                            fsafsfsdf
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                    </div>
                                        @elseif(isset($ext) && in_array($ext,['pdf','PDF']))
                                        <a href="{!! url($val->getPathname()) !!}" target="_blank"><img class='img-responsive'
                                                 src="{{ url(DEFAULT_IMAGE_PDF)}}"
                                                 alt="PDF File"
                                                 title="PDF File" style="width: 50px; text-align: center;"/></a>
                                        @elseif(isset($ext) && in_array($ext,['doc','docx']))
                                                <a href="{!! url($val->getPathname()) !!}" target="_blank"><img class='img-responsive'
                                                 src="{{ url(DEFAULT_IMAGE_DOC)}}"
                                                 alt="Document Files"
                                                 title="Document Files" style="width: 50px; text-align: center;"/></a>
                                        @elseif(isset($ext) && in_array($ext,['xls','xlsx']))
                                                        <a href="{!! url($val->getPathname()) !!}" target="_blank"><img class='img-responsive'
                                                 src="{{ url(DEFAULT_IMAGE_XLS)}}"
                                                 alt="Excel Files"
                                                 title="Excel Files" style="width: 50px; text-align: center;"/></a>
                                        @else
                                                                <a href="{!! url($val->getPathname()) !!}" target="_blank"><img class='img-responsive'
                                                 src="{{ url(DEFAULT_IMAGE_INVALID)}}"
                                                 alt="Invalid Files" title="Invalid Files" style="width: 50px; text-align: center;"/></a>
                                        @endif

                                </td>
                                <td>{!! $filename !!}</td>

                                {{--<td>--}}
                                    {{--<div class="btn-group pull-right">--}}
                                        {{--<button class="btn green  btn-outline dropdown-toggle"--}}
                                                {{--data-toggle="dropdown">--}}
                                            {{--Actions--}}
                                            {{--<i class="fa fa-angle-down"></i>--}}
                                        {{--</button>--}}
                                        {{--<ul class="dropdown-menu pull-right">--}}

                                            {{--<li>--}}
                                                {{--<a href="{{ url(ADMIN.'/cms/edit/'.$i) }}">--}}
                                                    {{--<i class="fa fa-edit"></i> Edit </a>--}}
                                            {{--</li>--}}
                                            {{--<li><a href="#confirmDelete" data-ids="{{ $val->id }}"--}}
                                            {{--data-user="{{ $val->title  }}" data-rel="delete"--}}
                                            {{--data-toggle="modal"--}}
                                            {{--data-title="Delete {{ $val->title or 'CMS' }}"--}}
                                            {{--data-message='Are you sure you want to delete this row ?'>--}}
                                            {{--<i class="fa fa-trash"></i> Delete </a>--}}
                                            {{--</li>--}}
                                        {{--</ul>--}}
                                    {{--</div>--}}
                                {{--</td>--}}
                            </tr>
                            @endforeach
                            <?php $i++; ?>
                        @endif
                        </tbody>
                    </table>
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
    <script src="{{url('resources/views/backend/cms/table-datatables-managed.min.js')}}" type="text/javascript"></script>
    <script src="{{url(RESOURCES_BACK_ASSETS.'/layouts/layout/scripts/bootstrap-lightbox.min.js')}}"
            type="text/javascript"></script>





    {{--<script src="{!! url(RESOURCES_BACK_ASSETS.'/global/plugins/jquery-file-upload/js/vendor/jquery.ui.widget.js') !!}"--}}
            {{--type="text/javascript"></script>--}}
    {{--<script src="{!! url(RESOURCES_BACK_ASSETS.'/global/plugins/jquery-file-upload/js/vendor/tmpl.min.js') !!}"--}}
            {{--type="text/javascript"></script>--}}
    {{--<script src="{!! url(RESOURCES_BACK_ASSETS.'/global/plugins/jquery-file-upload/js/vendor/load-image.min.js') !!}"--}}
            {{--type="text/javascript"></script>--}}
    {{--<script src="{!! url(RESOURCES_BACK_ASSETS.'/global/plugins/jquery-file-upload/js/vendor/canvas-to-blob.min.js') !!}"--}}
            {{--type="text/javascript"></script>--}}
    {{--<script src="{!! url(RESOURCES_BACK_ASSETS.'/global/plugins/jquery-file-upload/blueimp-gallery/jquery.blueimp-gallery.min.js') !!}"--}}
            {{--type="text/javascript"></script>--}}
    {{--<script src="{!! url(RESOURCES_BACK_ASSETS.'/global/plugins/jquery-file-upload/js/jquery.iframe-transport.js') !!}"--}}
            {{--type="text/javascript"></script>--}}


    {{--<script src="{!! url(RESOURCES_BACK_ASSETS.'/global/plugins/jquery-file-upload/js/jquery.fileupload.js') !!}"--}}
            {{--type="text/javascript"></script>--}}
    {{--<script src="{!! url(RESOURCES_BACK_ASSETS.'/global/plugins/jquery-file-upload/js/jquery.fileupload-process.js') !!}"--}}
            {{--type="text/javascript"></script>--}}
    {{--<script src="{!! url(RESOURCES_BACK_ASSETS.'/global/plugins/jquery-file-upload/js/jquery.fileupload-image.js') !!}"--}}
            {{--type="text/javascript"></script>--}}

    {{--<script src="{!! url(RESOURCES_BACK_ASSETS.'/global/plugins/jquery-file-upload/js/jquery.fileupload-validate.js') !!}"--}}
            {{--type="text/javascript"></script>--}}
    {{--<script src="{!! url(RESOURCES_BACK_ASSETS.'/global/plugins/jquery-file-upload/js/jquery.fileupload-ui.js') !!}"--}}
            {{--type="text/javascript"></script>--}}
    {{--<script src="{!! url(RESOURCES_BACK_ASSETS.'/pages/scripts/form-fileupload.min.js') !!}" type="text/javascript"></script>--}}


    <script>
        $("#btnRefresh").click(function () {
//            $('#data-table').DataTable().ajax.reload();
            $(".portlet-body").load(location.href + " .portlet-body", "");
            toastr.success('Reloaded', '', positionsClass);
        });
    </script>
@endsection
