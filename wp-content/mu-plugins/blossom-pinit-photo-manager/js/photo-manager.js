(function($) {
	'use strict';

	const PhotoManager = {
		currentSlot: null,
		frame: null,

		init: function() {
			this.bindEvents();
		},

		bindEvents: function() {
			$(document).on('click', '.btn-upload-photo', PhotoManager.openMediaUpload);
			$(document).on('click', '.btn-change-photo', PhotoManager.openMediaUpload);
			$(document).on('click', '.btn-remove-photo', PhotoManager.removePhoto);
		},

		openMediaUpload: function(e) {
			e.preventDefault();
			PhotoManager.currentSlot = $(this).closest('.photo-slot').data('slot');

			if (PhotoManager.frame) {
				PhotoManager.frame.open();
				return;
			}

			PhotoManager.frame = wp.media({
				title: 'Select Photo',
				button: {
					text: 'Use Photo'
				},
				multiple: false,
				library: {
					type: 'image'
				}
			});

			PhotoManager.frame.on('select', function() {
				const attachment = PhotoManager.frame.state().get('selection').first().toJSON();
				PhotoManager.savePhoto(PhotoManager.currentSlot, attachment.url);
			});

			PhotoManager.frame.open();
		},

		savePhoto: function(slot, url) {
			$.ajax({
				url: blossomPinitPhotos.ajaxUrl,
				type: 'POST',
				data: {
					action: 'blossom_pinit_save_photo',
					nonce: blossomPinitPhotos.nonce,
					slot: slot,
					url: url
				},
				success: function(response) {
					if (response.success) {
						PhotoManager.updateSlotUI(slot, url);
						PhotoManager.showNotice('Photo saved successfully', 'success');
					} else {
						PhotoManager.showNotice(response.data.message, 'error');
					}
				},
				error: function() {
					PhotoManager.showNotice('An error occurred', 'error');
				}
			});
		},

		removePhoto: function(e) {
			e.preventDefault();
			const slot = $(this).closest('.photo-slot').data('slot');

			if (!confirm('Are you sure you want to remove this photo?')) {
				return;
			}

			$.ajax({
				url: blossomPinitPhotos.ajaxUrl,
				type: 'POST',
				data: {
					action: 'blossom_pinit_remove_photo',
					nonce: blossomPinitPhotos.nonce,
					slot: slot
				},
				success: function(response) {
					if (response.success) {
						PhotoManager.updateSlotUI(slot, null);
						PhotoManager.showNotice('Photo removed successfully', 'success');
					} else {
						PhotoManager.showNotice(response.data.message, 'error');
					}
				},
				error: function() {
					PhotoManager.showNotice('An error occurred', 'error');
				}
			});
		},

		updateSlotUI: function(slot, photoUrl) {
			const $slot = $('[data-slot="' + slot + '"]');
			const $preview = $slot.find('.photo-slot-preview');

			if (photoUrl) {
				$preview.html(
					'<img src="' + photoUrl + '" alt="" class="slot-image">' +
					'<div class="photo-slot-actions">' +
					'<button class="button button-small btn-change-photo">Change</button>' +
					'<button class="button button-small button-secondary btn-remove-photo">Remove</button>' +
					'</div>'
				);
			} else {
				$preview.html(
					'<div class="photo-slot-empty">' +
					'<p>No image selected</p>' +
					'<button class="button btn-upload-photo">Upload Photo</button>' +
					'</div>'
				);
			}
		},

		showNotice: function(message, type) {
			const className = type === 'error' ? 'notice-error' : 'notice-success';
			const $notice = $('<div class="notice ' + className + ' is-dismissible"><p>' + message + '</p></div>');
			$('.wrap h1').after($notice);

			setTimeout(function() {
				$notice.fadeOut(function() {
					$(this).remove();
				});
			}, 3000);
		}
	};

	$(document).ready(function() {
		PhotoManager.init();
	});

})(jQuery);
