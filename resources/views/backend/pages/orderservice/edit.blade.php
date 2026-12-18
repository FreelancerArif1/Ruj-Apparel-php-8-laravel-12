
<form id="EditForm"
    method="POST"
    action="{{ route('orderservice.update', $orderservice->id) }}">

    @csrf
    @method('PUT')

    <div class="modal-header">

        <h1 class="modal-title fs-5" id="exampleModalLabel">
            Edit Order Service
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
                        value="{{ $orderservice->title }}"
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
                        placeholder="Enter Description">{!! $orderservice->description !!}</textarea>

                </div>
            </div>

            <!-- Icon -->
            <div class="col-md-12">
                <div class="form-group">
                    <label>Icon</label>
                    <input type="text" class="form-control" name="icon" value="{{ $orderservice->icon }}" placeholder='<i class="fa fa-facebook" aria-hidden="true"></i>'>
                    <b>Search Icon </b> <a  target="__blank" href="https://fontawesome.com/v4/icons/">Here</a>
                </div>
            </div>


            <!-- Serial -->

            <div class="col-md-6">
                <div class="form-group">

                    <label>Serial</label>

                    <input type="text"
                        class="form-control"
                        name="serial"
                        value="{{ $orderservice->serial }}"
                        placeholder="Enter Serial">

                </div>
            </div>

            <!-- Status -->

            <div class="col-md-6">
                <div class="form-group">

                    <label>Status</label>

                    <select name="status" class="form-control">

                        <option value="1"
                            {{ $orderservice->status == 1 ? 'selected' : '' }}>
                            Active
                        </option>

                        <option value="2"
                            {{ $orderservice->status == 2 ? 'selected' : '' }}>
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
