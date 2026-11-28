import { Controller } from '@hotwired/stimulus';

export default class extends Controller {
    static targets = ['guestName', 'roomCode'];

    connect() {
        this.guestNameTarget.value = getUsername() || '';
    }

    async joinRoom() {
        const username = this.guestNameTarget.value.trim();
        const userIcon = getUserIcon();
        const roomCode = this.roomCodeTarget.value.trim();

        if (!username || !roomCode) {
			// TODO: Show fancy Bootstrap warning popup.
            return;
        }

		const validationResult = await this.post(`/api/lobby/validate-join`, { username: username, userIcon: userIcon, roomCode: roomCode, });

		if (!validationResult.isValid) {
			return;
		}

		setUsername(validationResult.username);
		setUserIcon(validationResult.userIcon);
		setRoomCode(validationResult.roomCode);

        window.location.href = `/room`;
    }

    async createRoom() {
        const username = this.guestNameTarget.value.trim();
        const userIcon = getUserIcon();
        const roomCode = this.roomCodeTarget.value.trim();

        if (!username || !roomCode) {
			// TODO: Show fancy Bootstrap warning popup.
            return;
        }

		const validationResult = await this.post(`/api/lobby/validate-create`, { username: username, userIcon: userIcon, roomCode: roomCode, });

		if (!validationResult.isValid) {
			return;
		}

		setUsername(validationResult.username);
		setUserIcon(validationResult.userIcon);
		setRoomCode(validationResult.roomCode);

        window.location.href = `/room`;
    }

	async post(uri, body) {
		try {
			const response = await fetch(uri, body);
			const result = await response.json();

			if (!response.ok || !result.isValid) {
				// TODO: Show fancy Bootstrap warning popup.
				return;
			}

			return result;
		} catch (error) {
			// TODO: Show fancy Bootstrap error popup.
		}
	}
}