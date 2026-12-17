<form id="EditForm" method="POST" enctype="multipart/form-data" action="{{ route('about.update', $about->id) }}">
    @csrf
    @method('PUT')
    <div class="modal-header">
        <h1 class="modal-title fs-5" id="exampleModalLabel">Edit</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
    </div>





    <div class="modal-body">
        <div class="server_side_error"></div>
        <div class="row">
            <div class="col-md-12">
                <div class="form-group">
                    <label>Homepage About Title</label>
                    <input type="text" class="form-control" name="baner_title" value="{{ $about->baner_title }}"
                        placeholder="Enter  title">
                </div>
            </div>

            <div class="col-md-12">
                <div class="form-group">
                    <label>Homepage About Description</label>
                    <textarea class="form-control tinymceText" name="baner_description" placeholder="Enter description" rows="3">{!! $about->baner_description !!}</textarea>
                </div>
            </div>

            <div class="col-md-3">
                <div class="form-group">
                    <label>Homepage About Image 1</label>
                    <input type="file" class="form-control" name="about_homepage_image_1">
                    @if ($about->about_homepage_image_1)
                        <img class="about_homepage_image_1" src="{{ asset($about->about_homepage_image_1) }}" width="120" class="mt-2">
                    @endif
                </div>
            </div>
            <div class="col-md-3">
                <div class="form-group">
                    <label>Homepage About Image 2</label>
                    <input type="file" class="form-control" name="about_homepage_image_2">
                    @if ($about->about_homepage_image_2)
                        <img class="about_homepage_image_1" src="{{ asset($about->about_homepage_image_2) }}" width="120" class="mt-2">
                    @endif
                </div>
            </div>

            <div class="col-md-3">
                <div class="form-group">
                    <label>Homepage About Image 3 </label>
                    <input type="file" class="form-control" name="about_homepage_image_3">
                    @if ($about->about_homepage_image_3)
                        <img class="about_homepage_image_1" src="{{ asset($about->about_homepage_image_3) }}" width="120" class="mt-2">
                    @endif
                </div>
            </div>
            <div class="col-md-3">
                <div class="form-group">
                    <label>Homepage About Image 4 </label>
                    <input type="file" class="form-control" name="about_homepage_image_4">
                    @if ($about->about_homepage_image_4)
                        <img class="about_homepage_image_1" src="{{ asset($about->about_homepage_image_4) }}" width="120" class="mt-2">
                    @endif
                </div>
            </div>







            <!-- ===== About Banner Start ===== -->
            <div class="col-md-12">
                <div class="form-group">
                   <label>About Banner Title</label>
                    <textarea class="form-control tinymceText" placeholder="Enter Title" name="values_title" rows="3">{!! $about->values_title !!}</textarea>
                </div>
            </div>
            <div class="col-md-12">
                <div class="form-group">
                    <label>About Banner Description</label>
                    <textarea class="form-control tinymceText" placeholder="Enter Description" name="values_description" rows="3">{!! $about->values_description !!}</textarea>
                </div>
            </div>

            <div class="col-md-6 mb-4">
                <div class="form-group">
                    <label>About Banner Image</label>
                    <input type="file" class="form-control" name="values_image">
                    @if ($about->values_image)
                        <img src="{{ asset($about->values_image) }}" width="120" class="mt-2">
                    @endif
                </div>
            </div>
            <!-- ===== About Banner Start ===== -->







            <!-- ===== Story ===== -->
            <div class="col-md-12">
                <div class="form-group">
                    <label>About Page Story Title</label>
                    <textarea class="form-control tinymceText" name="story_title" rows="3">{!! $about->story_title !!}</textarea>
                </div>
            </div>
            <div class="col-md-12">
                <div class="form-group">
                    <label>About Page Story Description</label>
                    <textarea class="form-control tinymceText" name="story_description" rows="3">{!! $about->story_description !!}</textarea>
                </div>
            </div>

            <!-- <div class="col-md-6">
                <div class="form-group">
                    <label>About Page Story Image</label>
                    <input type="file" class="form-control" name="story_image">
                    @if ($about->story_image)
                        <img src="{{ asset($about->story_image) }}" width="120" class="mt-2">
                    @endif
                </div>
            </div> -->
            <!-- <div class="col-md-6">
                <div class="form-group">
                    <label>Banner Image (H:520px W:1920px)</label>
                    <input type="file" class="form-control" name="baner_image">
                    @if ($about->baner_image)
                        <img src="{{ asset($about->baner_image) }}" width="120" class="mt-2">
                    @endif
                </div>
            </div> 
            <div class="col-md-6">
                <div class="form-group">
                    <label>Vision Image</label>
                    <input type="file" class="form-control" name="vision_image">
                    @if ($about->vision_image)
                        <img src="{{ asset($about->vision_image) }}" width="120" class="mt-2">
                    @endif
                </div>
            </div> 
            <div class="col-md-6">
                <div class="form-group">
                    <label>Mission Image</label>
                    <input type="file" class="form-control" name="mission_image">
                    @if ($about->mission_image)
                        <img src="{{ asset($about->mission_image) }}" width="120" class="mt-2">
                    @endif
                </div>
            </div> 
            
            -->


            <!-- ===== Mission Start===== -->
            <div class="col-md-12">
                <div class="form-group">
                    <label>Mission Title</label>
                    <input type="text" class="form-control" name="mission_title" value="{{ $about->mission_title }}"
                        placeholder="Enter mission title">
                </div>
            </div>

            <div class="col-md-12">
                <div class="form-group">
                    <label>Mission Description</label>
                    <textarea class="form-control tinymceText" name="mission_description" rows="3">{!! $about->mission_description !!}</textarea>
                </div>
            </div>



            <!-- ===== Vision ===== -->
            <div class="col-md-12">
                <div class="form-group">
                    <label>Vision Title</label>
                    <input type="text" class="form-control" name="vision_title" value="{{ $about->vision_title }}"
                        placeholder="Enter vision title">
                </div>
            </div>

            <div class="col-md-12">
                <div class="form-group">
                    <label>Vision Description</label>
                    <textarea class="form-control tinymceText" name="vision_description" rows="3">{!! $about->vision_description !!}</textarea>
                </div>
            </div>




            <!-- ===== Leadership ===== -->
            <div class="col-md-12">
                <div class="form-group">
                    <label>FASHION VISION</label>
                    <input type="text" class="form-control" name="leadership_title"
                        value="{{ $about->leadership_title }}" placeholder="Enter leadership title">
                </div>
            </div>

            <div class="col-md-12">
                <div class="form-group">
                    <label>FASHION Title</label>
                    <textarea class="form-control tinymceText" name="leadership_description" rows="3">{!! $about->leadership_description !!}</textarea>
                </div>
            </div>
            <div class="col-md-12">
                <div class="form-group">
                    <label>FASHION Sub Title</label>
                    <textarea class="form-control tinymceText" name="leadership_subtile" rows="3">{!! $about->leadership_subtile !!}</textarea>
                </div>
            </div>

            <!-- <div class="col-md-6">
                <div class="form-group">
                    <label>Leadership Image</label>
                    <input type="file" class="form-control" name="leadership_image">
                    @if ($about->leadership_image)
                        <img src="{{ asset($about->leadership_image) }}" width="120" class="mt-2">
                    @endif
                </div>
            </div> -->

        </div>
    </div>








    <div class="modal-footer">
        <button type="submit" id="EditFormSubmitBtn" class="btn btn-sm btn-primary">Update</button>
    </div>
</form>


<style>
    .about_homepage_image_1{
        height: 100px;
        object-fit: contain;
        background: #ebebeb;
    }
</style>