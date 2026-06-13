/**
 * Admin Panel AJAX Handlers
 */

$(document).ready(function() {
    
    // Check if we are on the categories page or slides page
    const isCategoriesPage = $('#categoryList').length > 0;
    const isSlidesPage = $('#slideList').length > 0;

    if (isCategoriesPage) {
        loadCategories();
    }
    if (isSlidesPage) {
        loadSlides();
    }

    // -------------------------------------------------------------
    // CATEGORY FUNCTIONS
    // -------------------------------------------------------------

    function loadCategories() {
        $.ajax({
            url: 'ajax/categories.php?action=list',
            type: 'GET',
            dataType: 'json',
            success: function(response) {
                if (response.status === 'success') {
                    renderCategories(response.categories);
                } else {
                    showToast('error', response.message);
                }
            },
            error: function() {
                showToast('error', 'Failed to fetch categories.');
            }
        });
    }

    function renderCategories(categories) {
        const tbody = $('#categoryList');
        tbody.empty();

        if (categories.length === 0) {
            tbody.append('<tr><td colspan="7" class="text-center py-5 text-muted">No categories found. Click \'Add Category\' to create one.</td></tr>');
            return;
        }

        categories.forEach(function(cat) {
            const iconHtml = cat.icon 
                ? `<img src="uploads/${escapeHtml(cat.icon)}" alt="" class="category-icon">`
                : `<div class="category-icon d-flex align-items-center justify-content-center text-muted"><i class="fa-regular fa-image"></i></div>`;
            
            const checked = cat.status == 1 ? 'checked' : '';

            const row = `
                <tr data-id="${cat.id}">
                    <td>
                        <div class="d-flex flex-column gap-1">
                            <button class="btn btn-sm btn-outline-secondary py-0 px-1 sort-arrow-up" title="Move Up"><i class="fa-solid fa-chevron-up" style="font-size: 10px;"></i></button>
                            <button class="btn btn-sm btn-outline-secondary py-0 px-1 sort-arrow-down" title="Move Down"><i class="fa-solid fa-chevron-down" style="font-size: 10px;"></i></button>
                        </div>
                    </td>
                    <td class="fw-semibold text-secondary">#${cat.id}</td>
                    <td>${iconHtml}</td>
                    <td class="fw-bold text-dark">${escapeHtml(cat.title)}</td>
                    <td>
                        <input type="number" class="form-control form-control-sm sort-order-input" style="width: 80px;" value="${cat.sort_order}" data-id="${cat.id}">
                    </td>
                    <td>
                        <div class="form-check form-switch">
                            <input class="form-check-input status-toggle" type="checkbox" data-id="${cat.id}" ${checked}>
                        </div>
                    </td>
                    <td class="text-end">
                        <button class="btn btn-sm btn-outline-primary me-1 edit-category-btn" data-id="${cat.id}"><i class="fa-solid fa-pen-to-square"></i></button>
                        <button class="btn btn-sm btn-outline-danger delete-category-btn" data-id="${cat.id}"><i class="fa-solid fa-trash-can"></i></button>
                    </td>
                </tr>
            `;
            tbody.append(row);
        });
    }

    // Add Category Form Submission
    $('#addCategoryForm').on('submit', function(e) {
        e.preventDefault();
        const formData = new FormData(this);

        $.ajax({
            url: 'ajax/categories.php',
            type: 'POST',
            data: formData,
            contentType: false,
            processData: false,
            dataType: 'json',
            success: function(response) {
                if (response.status === 'success') {
                    showToast('success', 'Category added successfully!');
                    $('#addCategoryModal').modal('hide');
                    $('#addCategoryForm')[0].reset();
                    loadCategories();
                } else {
                    showToast('error', response.message);
                }
            },
            error: function() {
                showToast('error', 'Server error. Failed to add category.');
            }
        });
    });

    // Populate Edit Category Modal
    $(document).on('click', '.edit-category-btn', function() {
        const id = $(this).data('id');
        $.ajax({
            url: `ajax/categories.php?action=get&id=${id}`,
            type: 'GET',
            dataType: 'json',
            success: function(response) {
                if (response.status === 'success') {
                    const cat = response.category;
                    $('#editId').val(cat.id);
                    $('#editTitle').val(cat.title);
                    $('#editSort').val(cat.sort_order);
                    $('#editStatus').prop('checked', cat.status == 1);
                    
                    const iconContainer = $('#currentIconContainer');
                    iconContainer.empty();
                    if (cat.icon) {
                        iconContainer.append(`<img src="uploads/${escapeHtml(cat.icon)}" class="category-icon" style="width: 50px; height: 50px;">`);
                    } else {
                        iconContainer.append('<span class="text-muted small">No icon uploaded</span>');
                    }

                    $('#editCategoryModal').modal('show');
                } else {
                    showToast('error', response.message);
                }
            },
            error: function() {
                showToast('error', 'Failed to retrieve category details.');
            }
        });
    });

    // Update Category Form Submission
    $('#editCategoryForm').on('submit', function(e) {
        e.preventDefault();
        const formData = new FormData(this);

        $.ajax({
            url: 'ajax/categories.php',
            type: 'POST',
            data: formData,
            contentType: false,
            processData: false,
            dataType: 'json',
            success: function(response) {
                if (response.status === 'success') {
                    showToast('success', 'Category updated successfully!');
                    $('#editCategoryModal').modal('hide');
                    loadCategories();
                } else {
                    showToast('error', response.message);
                }
            },
            error: function() {
                showToast('error', 'Server error. Failed to update category.');
            }
        });
    });

    // Delete Category
    $(document).on('click', '.delete-category-btn', function() {
        const id = $(this).data('id');
        const csrfToken = $('input[name="csrf_token"]').first().val();

        Swal.fire({
            title: 'Are you sure?',
            text: "This will permanently delete the category and all its slides!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#ef4444',
            cancelButtonColor: '#6b7280',
            confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: 'ajax/categories.php',
                    type: 'POST',
                    data: {
                        action: 'delete',
                        id: id,
                        csrf_token: csrfToken
                    },
                    dataType: 'json',
                    success: function(response) {
                        if (response.status === 'success') {
                            showToast('success', 'Category deleted successfully.');
                            loadCategories();
                        } else {
                            showToast('error', response.message);
                        }
                    },
                    error: function() {
                        showToast('error', 'Failed to delete category.');
                    }
                });
            }
        });
    });

    // Toggle Category Status
    $(document).on('change', '.status-toggle', function() {
        const id = $(this).data('id');
        const status = this.checked ? 1 : 0;
        const csrfToken = $('input[name="csrf_token"]').first().val();

        $.ajax({
            url: 'ajax/categories.php',
            type: 'POST',
            data: {
                action: 'toggle_status',
                id: id,
                status: status,
                csrf_token: csrfToken
            },
            dataType: 'json',
            success: function(response) {
                if (response.status === 'success') {
                    showToast('success', 'Status updated.');
                } else {
                    showToast('error', response.message);
                    // Revert switch state
                    $(this).prop('checked', !this.checked);
                }
            },
            error: function() {
                showToast('error', 'Failed to update status.');
                $(this).prop('checked', !this.checked);
            }
        });
    });

    // Update Category Sort Order (on input change)
    $(document).on('change', '.sort-order-input', function() {
        const id = $(this).data('id');
        const sortVal = parseInt($(this).val()) || 0;
        updateSingleCategorySort(id, sortVal);
    });

    // Move Category Up / Down
    $(document).on('click', '.sort-arrow-up, .sort-arrow-down', function() {
        const row = $(this).closest('tr');
        const input = row.find('.sort-order-input');
        const id = input.data('id');
        let sortVal = parseInt(input.val()) || 0;
        
        if ($(this).hasClass('sort-arrow-up')) {
            sortVal = Math.max(0, sortVal - 1);
        } else {
            sortVal = sortVal + 1;
        }
        
        input.val(sortVal);
        updateSingleCategorySort(id, sortVal);
    });

    function updateSingleCategorySort(id, sortOrder) {
        const csrfToken = $('input[name="csrf_token"]').first().val();
        const orders = [{ id: id, sort_order: sortOrder }];

        $.ajax({
            url: 'ajax/categories.php?action=sort',
            type: 'POST',
            data: {
                orders: orders,
                csrf_token: csrfToken
            },
            dataType: 'json',
            success: function(response) {
                if (response.status === 'success') {
                    showToast('success', 'Sort order updated.');
                    loadCategories();
                } else {
                    showToast('error', response.message);
                }
            },
            error: function() {
                showToast('error', 'Failed to update sorting.');
            }
        });
    }


    // -------------------------------------------------------------
    // SLIDE FUNCTIONS
    // -------------------------------------------------------------

    function loadSlides() {
        const catId = $('#categoryFilter').val();
        $.ajax({
            url: `ajax/slides.php?action=list&category_id=${catId}`,
            type: 'GET',
            dataType: 'json',
            success: function(response) {
                if (response.status === 'success') {
                    renderSlides(response.slides);
                } else {
                    showToast('error', response.message);
                }
            },
            error: function() {
                showToast('error', 'Failed to fetch slides.');
            }
        });
    }

    function renderSlides(slides) {
        const tbody = $('#slideList');
        tbody.empty();

        if (slides.length === 0) {
            tbody.append('<tr><td colspan="9" class="text-center py-5 text-muted">No slides found. Click \'Add Slide\' to create one.</td></tr>');
            return;
        }

        slides.forEach(function(slide) {
            const imgHtml = slide.image 
                ? `<img src="uploads/${escapeHtml(slide.image)}" alt="" class="slide-thumbnail">`
                : `<div class="slide-thumbnail d-flex align-items-center justify-content-center text-muted"><i class="fa-regular fa-image"></i></div>`;
            
            const checked = slide.status == 1 ? 'checked' : '';
            const badgeText = slide.badge ? escapeHtml(slide.badge) : '';

            const row = `
                <tr data-id="${slide.id}">
                    <td>
                        <div class="d-flex flex-column gap-1">
                            <button class="btn btn-sm btn-outline-secondary py-0 px-1 sort-slide-up" title="Move Up"><i class="fa-solid fa-chevron-up" style="font-size: 10px;"></i></button>
                            <button class="btn btn-sm btn-outline-secondary py-0 px-1 sort-slide-down" title="Move Down"><i class="fa-solid fa-chevron-down" style="font-size: 10px;"></i></button>
                        </div>
                    </td>
                    <td class="fw-semibold text-secondary">#${slide.id}</td>
                    <td>${imgHtml}</td>
                    <td class="fw-bold text-dark">${escapeHtml(slide.category_title)}</td>
                    <td><span class="badge bg-secondary badge-custom">${badgeText}</span></td>
                    <td class="fw-bold text-dark">${escapeHtml(slide.title)}</td>
                    <td>
                        <input type="number" class="form-control form-control-sm sort-order-slide-input" style="width: 80px;" value="${slide.sort_order}" data-id="${slide.id}">
                    </td>
                    <td>
                        <div class="form-check form-switch">
                            <input class="form-check-input status-slide-toggle" type="checkbox" data-id="${slide.id}" ${checked}>
                        </div>
                    </td>
                    <td class="text-end">
                        <button class="btn btn-sm btn-outline-primary me-1 edit-slide-btn" data-id="${slide.id}"><i class="fa-solid fa-pen-to-square"></i></button>
                        <button class="btn btn-sm btn-outline-danger delete-slide-btn" data-id="${slide.id}"><i class="fa-solid fa-trash-can"></i></button>
                    </td>
                </tr>
            `;
            tbody.append(row);
        });
    }

    // Filter slides by Category
    $('#categoryFilter').on('change', function() {
        loadSlides();
    });

    // Add Slide Form Submission
    $('#addSlideForm').on('submit', function(e) {
        e.preventDefault();
        const formData = new FormData(this);

        $.ajax({
            url: 'ajax/slides.php',
            type: 'POST',
            data: formData,
            contentType: false,
            processData: false,
            dataType: 'json',
            success: function(response) {
                if (response.status === 'success') {
                    showToast('success', 'Slide added successfully!');
                    $('#addSlideModal').modal('hide');
                    $('#addSlideForm')[0].reset();
                    loadSlides();
                } else {
                    showToast('error', response.message);
                }
            },
            error: function() {
                showToast('error', 'Server error. Failed to add slide.');
            }
        });
    });

    // Populate Edit Slide Modal
    $(document).on('click', '.edit-slide-btn', function() {
        const id = $(this).data('id');
        $.ajax({
            url: `ajax/slides.php?action=get&id=${id}`,
            type: 'GET',
            dataType: 'json',
            success: function(response) {
                if (response.status === 'success') {
                    const slide = response.slide;
                    $('#editSlideId').val(slide.id);
                    $('#editCategorySelect').val(slide.category_id);
                    $('#editBadge').val(slide.badge);
                    $('#editSlideTitle').val(slide.title);
                    $('#editDescription').val(slide.description);
                    $('#editBtnText').val(slide.button_text);
                    $('#editBtnLink').val(slide.button_link);
                    $('#editSlideSort').val(slide.sort_order);
                    $('#editSlideStatus').prop('checked', slide.status == 1);
                    
                    const imgContainer = $('#currentSlideImageContainer');
                    imgContainer.empty();
                    if (slide.image) {
                        imgContainer.append(`<img src="uploads/${escapeHtml(slide.image)}" class="slide-thumbnail" style="width: 100px; height: 100px;">`);
                    } else {
                        imgContainer.append('<span class="text-muted small">No image uploaded</span>');
                    }

                    $('#editSlideModal').modal('show');
                } else {
                    showToast('error', response.message);
                }
            },
            error: function() {
                showToast('error', 'Failed to retrieve slide details.');
            }
        });
    });

    // Update Slide Form Submission
    $('#editSlideForm').on('submit', function(e) {
        e.preventDefault();
        const formData = new FormData(this);

        $.ajax({
            url: 'ajax/slides.php',
            type: 'POST',
            data: formData,
            contentType: false,
            processData: false,
            dataType: 'json',
            success: function(response) {
                if (response.status === 'success') {
                    showToast('success', 'Slide updated successfully!');
                    $('#editSlideModal').modal('hide');
                    loadSlides();
                } else {
                    showToast('error', response.message);
                }
            },
            error: function() {
                showToast('error', 'Server error. Failed to update slide.');
            }
        });
    });

    // Delete Slide
    $(document).on('click', '.delete-slide-btn', function() {
        const id = $(this).data('id');
        const csrfToken = $('input[name="csrf_token"]').first().val();

        Swal.fire({
            title: 'Are you sure?',
            text: "This slide will be permanently deleted!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#ef4444',
            cancelButtonColor: '#6b7280',
            confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: 'ajax/slides.php',
                    type: 'POST',
                    data: {
                        action: 'delete',
                        id: id,
                        csrf_token: csrfToken
                    },
                    dataType: 'json',
                    success: function(response) {
                        if (response.status === 'success') {
                            showToast('success', 'Slide deleted successfully.');
                            loadSlides();
                        } else {
                            showToast('error', response.message);
                        }
                    },
                    error: function() {
                        showToast('error', 'Failed to delete slide.');
                    }
                });
            }
        });
    });

    // Toggle Slide Status
    $(document).on('change', '.status-slide-toggle', function() {
        const id = $(this).data('id');
        const status = this.checked ? 1 : 0;
        const csrfToken = $('input[name="csrf_token"]').first().val();

        $.ajax({
            url: 'ajax/slides.php',
            type: 'POST',
            data: {
                action: 'toggle_status',
                id: id,
                status: status,
                csrf_token: csrfToken
            },
            dataType: 'json',
            success: function(response) {
                if (response.status === 'success') {
                    showToast('success', 'Status updated.');
                } else {
                    showToast('error', response.message);
                    $(this).prop('checked', !this.checked);
                }
            },
            error: function() {
                showToast('error', 'Failed to update status.');
                $(this).prop('checked', !this.checked);
            }
        });
    });

    // Update Slide Sort Order (on input change)
    $(document).on('change', '.sort-order-slide-input', function() {
        const id = $(this).data('id');
        const sortVal = parseInt($(this).val()) || 0;
        updateSingleSlideSort(id, sortVal);
    });

    // Move Slide Up / Down
    $(document).on('click', '.sort-slide-up, .sort-slide-down', function() {
        const row = $(this).closest('tr');
        const input = row.find('.sort-order-slide-input');
        const id = input.data('id');
        let sortVal = parseInt(input.val()) || 0;
        
        if ($(this).hasClass('sort-slide-up')) {
            sortVal = Math.max(0, sortVal - 1);
        } else {
            sortVal = sortVal + 1;
        }
        
        input.val(sortVal);
        updateSingleSlideSort(id, sortVal);
    });

    function updateSingleSlideSort(id, sortOrder) {
        const csrfToken = $('input[name="csrf_token"]').first().val();
        const orders = [{ id: id, sort_order: sortOrder }];

        $.ajax({
            url: 'ajax/slides.php?action=sort',
            type: 'POST',
            data: {
                orders: orders,
                csrf_token: csrfToken
            },
            dataType: 'json',
            success: function(response) {
                if (response.status === 'success') {
                    showToast('success', 'Sort order updated.');
                    loadSlides();
                } else {
                    showToast('error', response.message);
                }
            },
            error: function() {
                showToast('error', 'Failed to update slide sorting.');
            }
        });
    }

    // -------------------------------------------------------------
    // UTILITY FUNCTIONS
    // -------------------------------------------------------------

    function showToast(icon, title) {
        const Toast = Swal.mixin({
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 3000,
            timerProgressBar: true,
            didOpen: (toast) => {
                toast.addEventListener('mouseenter', Swal.stopTimer)
                toast.addEventListener('mouseleave', Swal.resumeTimer)
            }
        });

        Toast.fire({
            icon: icon,
            title: title
        });
    }

    function escapeHtml(text) {
        if (!text) return '';
        return text
            .toString()
            .replace(/&/g, "&amp;")
            .replace(/</g, "&lt;")
            .replace(/>/g, "&gt;")
            .replace(/"/g, "&quot;")
            .replace(/'/g, "&#039;");
    }
});
