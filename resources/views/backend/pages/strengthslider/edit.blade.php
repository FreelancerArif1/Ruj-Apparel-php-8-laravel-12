
<form id="EditForm"
    method="POST"
    enctype="multipart/form-data"
    action="{{ route('strengthslider.update', $strengthslider->id) }}">

    @csrf
    @method('PUT')

    <div class="modal-header">

        <h1 class="modal-title fs-5" id="exampleModalLabel">
            Edit Strength Slider
        </h1>

        <button type="button" class="btn-close"
            data-bs-dismiss="modal"></button>

    </div>

    <div class="modal-body">

        <div class="row">

            <div class="server_side_error"></div>

            <!-- Title -->

            <div class="col-md-12">

                <div class="form-group">

                    <label>Title</label>

                    <input type="text"
                        class="form-control"
                        name="title"
                        value="{{ $strengthslider->title }}"
                        placeholder="Enter Title">

                </div>

            </div>

            <!-- Description -->

            <div class="col-md-12">

                <div class="form-group">

                    <label>Description</label>

                    <textarea
                        class="form-control tinymceText"
                        name="description"
                        rows="3"
                        placeholder="Enter Description">{!! $strengthslider->description !!}</textarea>

                </div>

            </div>

            <!-- Image -->

            <div class="col-md-6">

                <div class="form-group">

                    <label>Image (H:1920px W:1000px)</label>

                    <input type="file"
                        class="form-control"
                        name="image"
                        accept="image/jpeg,image/png,image/webp">

                    @if ($strengthslider->image)

                        <img src="{{ asset($strengthslider->image) }}"
                            width="120"
                            class="mt-2"
                            alt="Strength Slider">

                    @endif

                </div>

            </div>
            <div class="col-md-12">

                <div class="form-group">

                    <label>Icon</label>

                    <input type="text"
                        class="form-control"
                        name="icon"
                        value="{{ $strengthslider->icon }}"
                        placeholder="Enter Icon">
                         <b>Search Icon </b> <a  target="__blank" href="https://fontawesome.com/v4/icons/">Here</a>

                </div>

            </div>
            <div class="col-md-12">

                <div class="form-group">

                    <label>Link</label>

                    <input type="text"
                        class="form-control"
                        name="link"
                        value="{{ $strengthslider->link }}"
                        placeholder="Enter Link">

                </div>

            </div>


            <!-- Serial -->

            <div class="col-md-6">

                <div class="form-group">

                    <label>Serial</label>

                    <input type="text"
                        class="form-control"
                        name="serial"
                        value="{{ $strengthslider->serial }}"
                        placeholder="Enter Serial">

                </div>

            </div>

            <!-- Status -->

            <div class="col-md-6">

                <div class="form-group">

                    <label>Status</label>

                    <select name="status" class="form-control">

                        <option value="1"
                            {{ $strengthslider->status == 1 ? 'selected' : '' }}>
                            Active
                        </option>

                        <option value="2"
                            {{ $strengthslider->status == 2 ? 'selected' : '' }}>
                            Inactive
                        </option>

                    </select>

                </div>

            </div>

        </div>

    </div>

    <div class="modal-footer">

        <button type="submit"
            id="EditFormSubmitBtn"
            class="btn btn-sm btn-primary">
            Update
        </button>

    </div>

</form>
