
<!-- Create Order Modal -->

<div class="modal fade" id="CreateModalOpen" tabindex="-1"
    aria-labelledby="exampleModalLabel" aria-hidden="true">

    <div class="modal-dialog modal-lg">

        <div class="modal-content">

            <form id="CreateForm"
                action="{{ route('ordertracking.store') }}"
                method="POST"
                enctype="multipart/form-data">

                @csrf

                <div class="modal-header">

                    <h1 class="modal-title fs-5" id="exampleModalLabel">
                        Add New Order Tracking
                    </h1>

                    <button type="button" class="btn-close"
                        data-bs-dismiss="modal">
                    </button>

                </div>

                <div class="modal-body">

                    <div class="row">

                        <div class="server_side_error"></div>

                        <!-- Order Code -->
                        <div class="col-md-6">
                            <div class="form-group">

                                <label>Order Code</label>

                                <input type="text"
                                    class="form-control"
                                    name="code"
                                    placeholder="Enter Order Code"
                                    required>

                            </div>
                        </div>

                        <!-- Product -->
                        <div class="col-md-6">
                            <div class="form-group">

                                <label>Product</label>

                                <input type="text"
                                    class="form-control"
                                    name="product"
                                    placeholder="Enter Product Name">

                            </div>
                        </div>

                        <!-- Fabric -->
                        <div class="col-md-6">
                            <div class="form-group">

                                <label>Fabric</label>

                                <input type="text"
                                    class="form-control"
                                    name="fabric"
                                    placeholder="Enter Fabric">

                            </div>
                        </div>

                        <!-- Color -->
                        <div class="col-md-6">
                            <div class="form-group">

                                <label>Color</label>

                                <input type="text"
                                    class="form-control"
                                    name="color"
                                    placeholder="Enter Color">

                            </div>
                        </div>

                        <!-- Size -->
                        <div class="col-md-6">
                            <div class="form-group">

                                <label>Size</label>

                                <input type="text"
                                    class="form-control"
                                    name="size"
                                    placeholder="S, M, L, XL, XXL">

                            </div>
                        </div>

                        <!-- Delivery Date -->
                        <div class="col-md-6">
                            <div class="form-group">

                                <label>Delivery Date</label>

                                <input type="date"
                                    class="form-control"
                                    name="delivery_date">

                            </div>
                        </div>

                        <!-- Thumbnail -->
                        <div class="col-md-12">
                            <div class="form-group">

                                <label>Product Image</label>

                                <input type="file"
                                    class="form-control"
                                    name="thumbnail"
                                    accept="image/jpeg,image/png,image/webp">

                            </div>
                        </div>

                        <!-- Order Stage -->
                        <div class="col-md-6">
                            <div class="form-group">

                                <label>Order Production Stage</label>

                                <select name="stage_index"
                                    id="create_stage_index"
                                    class="form-control"
                                    required>

                                    @foreach (\App\Models\OrderTracking::stages() as $index => $stage)

                                        <option value="{{ $index }}"
                                            {{ $index == 0 ? 'selected' : '' }}>

                                            {{ $stage }}

                                        </option>

                                    @endforeach

                                </select>

                            </div>
                        </div>

                        <!-- Status Preview -->
                        <div class="col-md-6">
                            <div class="form-group">

                                <label>Current Status</label>

                                <input type="text"
                                    id="create_current_status"
                                    class="form-control"
                                    value="Confirmed"
                                    readonly>

                            </div>
                        </div>

                        <!-- Serial -->
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Serial</label>
                                <input type="text"
                                    class="form-control"
                                    name="serial"
                                    placeholder="Enter Serial">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Active</label>
                                <select name="active" class="form-control">
                                    <option value="1" selected>Active</option>
                                    <option value="2">Inactive </option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Show on Homepage</label>
                                <select name="homepage" class="form-control">
                                    <option value="1" selected>Yes</option>
                                    <option value="0">No </option>
                                </select>
                            </div>
                        </div>



                        <!-- Progress Preview -->
                        <div class="col-md-12 mt-3">

                            <label>
                                Progress:
                                <strong id="create_progress_value">0%</strong>
                            </label>

                            <div class="progress" style="height: 15px;">

                                <div id="create_progress_bar"
                                    class="progress-bar bg-success"
                                    role="progressbar"
                                    style="width: 0%;">

                                </div>

                            </div>

                        </div>

                    </div>

                </div>

                <div class="modal-footer">

                    <button type="submit"
                        id="CreateModalSubmitBtn"
                        class="btn btn-sm btn-primary">

                        Submit

                    </button>

                </div>

            </form>

        </div>

    </div>

</div>


<!-- Edit Order Modal -->

<div class="modal fade" id="editModal" tabindex="-1"
    aria-labelledby="exampleModalLabel" aria-hidden="true">

    <div class="modal-dialog modal-lg">

        <div class="modal-content">

        </div>

    </div>

</div>


<!-- Create Form Stage Preview -->

<script>
    $(document).ready(function() {

        const stageData = {
            0: {
                status: 'Confirmed',
                percent: 0
            },
            1: {
                status: 'Cutting',
                percent: 15
            },
            2: {
                status: 'Stitching',
                percent: 30
            },
            3: {
                status: 'Finishing',
                percent: 45
            },
            4: {
                status: 'QC Check',
                percent: 65
            },
            5: {
                status: 'Packing',
                percent: 85
            },
            6: {
                status: 'Shipped',
                percent: 100
            }
        };

        $('#create_stage_index').on('change', function() {

            let stage = $(this).val();

            let current = stageData[stage];

            $('#create_current_status').val(current.status);

            $('#create_progress_value').text(
                current.percent + '%'
            );

            $('#create_progress_bar').css(
                'width',
                current.percent + '%'
            );

        });

    });
</script>
