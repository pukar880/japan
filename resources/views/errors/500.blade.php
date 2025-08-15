{{--@extends('errors::minimal')--}}

{{--@section('title', __('Server Error'))--}}
{{--@section('code', '500')--}}
{{--@section('message', __('Server Error'))--}}


@extends('backend.template.main_template')
@section('site_title')<title>500-Error</title>@endsection
@section('css')
@endsection
@section('content')
    <div class="row">
        <div class="col-md-12">
            <!-- BEGIN EXAMPLE TABLE PORTLET-->
            <div class="portlet light bordered">
                <div class="portlet-title">
                    <div class="caption font-dark">
                        <i class="fa fa-warning font-dark"></i>
                        <span class="caption-subject bold uppercase"> 500 - Error</span>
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
                                <div class="btn-group">
                                    <h1>Opps! Error</h1>
                                    <p>500 - Server Error</p>
                                    <div>
                                        <a href="{{ url(ADMIN) }}" class="btn btn-primary"><span class="fa fa-home"></span> Go back to Dashboard</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- END EXAMPLE TABLE PORTLET-->
    </div>
@endsection
@section('script')
@endsection
