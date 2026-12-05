import { Controller } from '@hotwired/stimulus';
import { getRoomCode, getUsername, getUserIcon, setUserIcon, post, showWarning, showError } from '../app.js';

export default class extends Controller {
    static targets = [];

    connect() {
		const username = getUsername();
		this.onEmojiClickHandler = this.onEmojiClick.bind(this);

		this.element.
			querySelectorAll('.guest-list-item').
			forEach(x => {
				const nameElement = x.querySelector('.guest-name');
				const emojiPicker = x.querySelector('.guest-emoji-picker');

				if (nameElement?.textContent.trim() === username) {
					x.classList.add('me');

					const badge = x.querySelector('.guest-me-tag');
					badge.hidden = false;

					// Record the proper target. Because we're in a list of items, the controller doesn't know what
					// the target of data-guest-target element is.
					this.userIconTarget = x.querySelector('.guest-icon');

					if (this.userIconTarget) {
						this.userIconTarget.dataset.action = 'click->guest#toggleEmojiPicker';
					}

					// Manually hook up the event listener. Because we're in a list of items, the controller doesn't
					// know what the target of data-guest-target element is.
					emojiPicker.addEventListener('emoji-click', this.onEmojiClickHandler);
					this.emojiPickerTarget = emojiPicker;
				} else {
					// Remove the picker for every guest row that isn't representing the current user. If we could 
					// do this in Twig, that would've been great. But Twig doesn't have access to the session storage,
					// so it doesn't know which user is the current one. An authentication system or server session
					// would help, but in the current setup the server can be stateless.
			        emojiPicker?.remove();
				}
		});
    }

	disconnect() {
		this.emojiPickerTarget.removeEventListener('emoji-click', this.onEmojiClickHandler);
	}

	toggleEmojiPicker() {
		this.emojiPickerTarget.hidden = !this.emojiPickerTarget.hidden;
	}

	async onEmojiClick(event) {
		this.userIconTarget.textContent = event.detail.unicode;
		setUserIcon(event.detail.unicode);

		this.emojiPickerTarget.hidden = true;

		const roomCode = getRoomCode();
		await post(`/api/guests/${roomCode}/update`, {
			username: getUsername(),
			userIcon: getUserIcon()
		});
	};
}