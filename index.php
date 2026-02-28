<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Business Listing & Rating System</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="css/custom.css">
</head>

<body>
    <div class="container mt-5">
        <h1 class="mb-4 text-center">Business Listing & Rating</h1>
        <div class="d-flex justify-content-end mb-3">
            <button class="btn btn-primary" id="addBusinessBtn">+ Add Business</button>
        </div>
        <div class="table-responsive">
            <table class="table table-hover table-bordered align-middle" id="businessTable">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Business Name</th>
                        <th>Address</th>
                        <th>Phone</th>
                        <th>Email</th>
                        <th>Actions</th>
                        <th>Average Rating</th>
                    </tr>
                </thead>
                <tbody id="tableBody">
                    <!-- loaded via AJAX -->
                </tbody>
            </table>
        </div>
    </div>

    <!-- Add Business Modal -->
    <div class="modal fade" id="addModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Add Business</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="addForm">
                        <div class="mb-3">
                            <label>Business Name *</label>
                            <input type="text" name="name" class="form-control" required
                                pattern="^[A-Za-z0-9\s&.-]{2,100}$"
                                title="2-100 characters, letters, numbers, spaces, &, ., -">
                        </div>
                        <div class="mb-3">
                            <label>Address *</label>
                            <textarea name="address" class="form-control" required pattern="^[A-Za-z0-9\s,.-]{5,200}$"
                                title="5-200 characters, letters, numbers, spaces, commas, dots, hyphens"></textarea>
                        </div>
                        <div class="mb-3">
                            <label>Phone *</label>
                            <input type="tel" name="phone" class="form-control" required pattern="^[0-9+\-\s()]{7,20}$"
                                title="7-20 digits, spaces, +, -, (, )">
                        </div>
                        <div class="mb-3">
                            <label>Email *</label>
                            <input type="email" name="email" class="form-control" required>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-primary" id="saveAddBtn">Save</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Edit Business Modal -->
    <div class="modal fade" id="editModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Business</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="editForm">
                        <input type="hidden" name="id" id="editId">
                        <div class="mb-3">
                            <label>Business Name *</label>
                            <input type="text" name="name" id="editName" class="form-control" required
                                pattern="^[A-Za-z0-9\s&.-]{2,100}$">
                        </div>
                        <div class="mb-3">
                            <label>Address *</label>
                            <textarea name="address" id="editAddress" class="form-control" required
                                pattern="^[A-Za-z0-9\s,.-]{5,200}$"></textarea>
                        </div>
                        <div class="mb-3">
                            <label>Phone *</label>
                            <input type="tel" name="phone" id="editPhone" class="form-control" required
                                pattern="^[0-9+\-\s()]{7,20}$">
                        </div>
                        <div class="mb-3">
                            <label>Email *</label>
                            <input type="email" name="email" id="editEmail" class="form-control" required>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-primary" id="saveEditBtn">Update</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Rating Modal -->
    <div class="modal fade" id="ratingModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Rate this Business</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="ratingForm">
                        <input type="hidden" name="business_id" id="ratingBusinessId">
                        <div class="mb-3">
                            <label>Your Name *</label>
                            <input type="text" name="name" id="ratingName" class="form-control" required
                                pattern="^[A-Za-z\s]{2,50}$" title="2-50 letters and spaces">
                        </div>
                        <div class="mb-3">
                            <label>Email *</label>
                            <input type="email" name="email" id="ratingEmail" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label>Phone *</label>
                            <input type="tel" name="phone" id="ratingPhone" class="form-control" required
                                pattern="^[0-9+\-\s()]{7,20}$">
                        </div>
                        <div class="mb-3">
                            <label>Rating *</label>
                            <div id="ratingStars"></div>
                            <input type="hidden" name="rating" id="ratingValue" required>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-primary" id="submitRatingBtn">Submit Rating</button>
                </div>
            </div>
        </div>
    </div>

    <!-- jQuery, Bootstrap, Raty, Custom JS -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/raty/2.9.0/jquery.raty.min.js"></script>
    <script src="js/custom.js"></script>
</body>

</html>