{{--@extends('errors::minimal')--}}

{{--@section('title', __('Unauthorized'))--}}
{{--@section('code', '401')--}}
{{--@section('message', __('Unauthorized'))--}}

@extends('backend.template.main_template')
@section('site_title')<title>401-Error</title>@endsection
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
                        <span class="caption-subject bold uppercase"> 401 - Error</span>
                    </div>
                    <div class="actions">
                        <a class="btn btn-transparent dark btn-outline btn-circle btn-sm active"
                           href="{{ URL::previous() }}"><i class="icon-action-undo"></i> Back </a>
                    </div>
                </div>
                <div class="portlet-body">
                    <div class="table-toolbar">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="btn-group">
                                    <h1>Oops 401! That page can’t be Authorized.</h1>
                                    <p>401 - Sorry, the page you are looking for could not be Authorized.</p>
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

