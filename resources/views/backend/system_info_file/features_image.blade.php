<hr>
<div class="form-group">
    <label class="control-label col-md-2">Image
        <span class="required"> * </span>
    </label>
    <div class="col-md-10">
        <div class="fileinput fileinput-new" data-provides="fileinput">
            <div class="fileinput-new thumbnail" style="width: 200px; height: 150px;">
                <?php
                if (isset($system_info_fileSel)) {
                    $features_image = (isset($system_info_fileSel->features_image)) ? $system_info_fileSel->features_image : '';
                } else {
                    $features_image = '';
                }
                ?>
                @if (File::exists($features_image))
                    <a data-toggle="lightbox" href="#demoLightbox_{{$system_info_fileSel->id}}"><img
                                src="{!! url($features_image) !!}"
                                alt="{{$system_info_fileSel->config_name ?? '' }}" title="{{$system_info_fileSel->config_name ?? '' }}"/></a>
                    <div id="demoLightbox_{{$system_info_fileSel->id}}" class="lightbox fade" tabindex="-1" role="dialog"
                         aria-hidden="true">
                        <div class="lightbox-dialog">
                            <div class="lightbox-content">
                                <img src="{!! url($features_image) !!}">
                                <div class="lightbox-caption">
                                    {{$system_info_fileSel->config_name ?? '' }}
                                </div>
                            </div>
                        </div>
                    </div>
                    <input type="hidden" name="features_image"
                           value="{{ $features_image ??'default' }}">

                @else
                    <img src="{{ url(DEFAULT_NO_IMAGE)}}" alt=""/>
                @endif
            </div>
            <div class="fileinput-preview fileinput-exists thumbnail"
                 style="max-width: 324px; max-height: 150px;"></div>
            <div>
                                          <span class="btn default btn-file" style="width: 200px;">
                                            <span class="fileinput-new"> Select image </span>
                                            <span class="fileinput-exists"> Change </span>
                                            <input type="file" id="img" name="features_image"
                                                   data-allowed-file-extensions='["png", "jpg"]'/> </span>
                <a href="javascript:;" class="btn red fileinput-exists"
                   data-dismiss="fileinput"> Remove </a>
            </div>

            <div style="max-width: 500px; padding-top: 10px;"> Approprate Size : <span
                        class="approprate_size">W:<span
                            id="features_image_width_fetch_display"></span>, H:<span
                            id="features_image_height_fetch_display"></span> </span></div>
        </div>
    </div>
</div>
