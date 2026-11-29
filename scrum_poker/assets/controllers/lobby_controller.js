import { Controller } from '@hotwired/stimulus';
import { getUsername, setUsername, getUserIcon, setUserIcon, setRoomCode, post, showWarning, showError } from '../app.js';

export default class extends Controller {
    static targets = ['guestName', 'roomCode'];

    connect() {
        this.guestNameTarget.value = getUsername() || '';
    }

    async joinRoom() {
        const username = this.guestNameTarget.value.trim();
        const userIcon = getUserIcon();
        const roomCode = this.roomCodeTarget.value.trim();

		if (!username) {
			showWarning("Invalid", "Please fill in a name.");
			return;
		}

		if (!roomCode) {
			showWarning("Invalid", "Please fill in a room to join.");
			return;
		}

		const validationResult = await post(`/api/lobby/validate-join`, { username: username, userIcon: userIcon, roomCode: roomCode, });

		if (!validationResult.isValid) {
			showWarning("Cannot Join Room", validationResult.errorMessage);
			return;
		}

		setUsername(validationResult.username);
		setUserIcon(validationResult.userIcon);
		setRoomCode(validationResult.roomCode);

        window.location.href = `/room/${validationResult.roomCode}`;
    }

    async createRoom() {
        const username = this.guestNameTarget.value.trim();
        const userIcon = getUserIcon();
        const roomCode = this.roomCodeTarget.value.trim();

		if (!username) {
			showWarning("Invalid", "Please fill in a name.");
			return;
		}

		const validationResult = await post(`/api/lobby/validate-create`, { username: username, userIcon: userIcon, roomCode: roomCode, });

		if (!validationResult.isValid) {
			showWarning("Cannot Create Room", validationResult.errorMessage);
			return;
		}

		setUsername(validationResult.username);
		setUserIcon(validationResult.userIcon);
		setRoomCode(validationResult.roomCode);

        window.location.href = `/room/${validationResult.roomCode}`;
    }
}