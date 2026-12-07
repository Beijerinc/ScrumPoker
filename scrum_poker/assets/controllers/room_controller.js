import { Controller } from '@hotwired/stimulus';
import { getUsername, getUserIcon, setUserIcon, getRoomCode, post, showWarning, showError } from '../app.js';
import { getComponent } from '@symfony/ux-live-component';
import { Modal } from 'bootstrap';

export default class extends Controller {
    static targets = [];

    async connect() {
		const roomCode = getRoomCode();

		// Can't get authorization and proxy through the web server to work. Not sure what's going on.
		// await post(`/api/room/${roomCode}/broadcast-connect`);

		// const url = new URL('/.well-known/mercure');
		// url.searchParams.set('match', `Room/${roomCode}`);

		// this.eventSource = new EventSource(url, {
		// 	withCredentials: true
		// });

		const url = new URL('http://127.0.0.1:3000/.well-known/mercure');
		url.searchParams.set('match', `Room/${roomCode}`);

		this.eventSource = new EventSource(url);
		this.eventSource.onmessage = event => this.handleRoomEvent(event);
    }

	disconnect() {
		this.eventSource?.close();
	}

	async handleRoomEvent(event) {
		const data = JSON.parse(event.data);
		console.log('Room event: ', data);

		switch (data.event) {
			case "timer_updated":
				const timerElement = document.querySelector('#timer');

				const timerComponent = await getComponent(timerElement);
				timerComponent.set('timeRemaining', data.timeRemaining);
				timerComponent.render();

				if ((!data.timeRemaining || data.timeRemaining <= 0) && !data.isInterrupted) {
					const estimateElement = document.querySelector('#estimate-picker');
					const estimateComponent = await getComponent(estimateElement);
					estimateComponent.set('isRoundOver', true);
					estimateComponent.render();
				}
				break;
			case "guests_changed":
				const guestElement = document.querySelector('#guest-list');
				const guestComponent = await getComponent(guestElement);
				await guestComponent.render();
				break;
			case "rounds_changed":
				const timerElement2 = document.querySelector('#timer');
				const timerController = this.application.getControllerForElementAndIdentifier(
					timerElement2.firstElementChild,
					'timer'
				);

				timerController.stop();
				const timerComponent2 = await getComponent(timerElement2);
				timerComponent2.render();

				const roundElement = document.querySelector('#round-list');
				const roundComponent = await getComponent(roundElement);
				await roundComponent.render();

				const estimateElement2 = document.querySelector('#estimate-picker');
				const estimateComponent2 = await getComponent(estimateElement2);
				estimateComponent2.set('isRoundOver', false);
				estimateComponent2.render();
				break;
			case "theme_changed":
				const estimateElement = document.querySelector('#estimate-picker');
				const estimateComponent = await getComponent(estimateElement);
				estimateComponent.set('theme', data.theme);
				await estimateComponent.render();
				break;
			case "session_finished":
				const roomCode = getRoomCode();
				window.location.href = `/results/${roomCode}`;
				break;
		}
	}

	async changeTheme(e) {
		const roomCode = getRoomCode();
		await post(`/api/room/${roomCode}/theme`, { theme: e.target.id, });
	}

	async showAddRounds() {
		const roomCode = getRoomCode();
		const roundNames = await post(`/api/room/${roomCode}/get-future-rounds`);

		document.querySelector('#round-names').value = roundNames.join("\n");

   		const modalElement = document.getElementById('add-rounds-modal');
		const modal = Modal.getOrCreateInstance(modalElement);
		modal.show();
	}

	async saveRounds() {
		const roomCode = getRoomCode();
		await post(`/api/room/${roomCode}/save-rounds`, { rounds: document.querySelector('#round-names').value });
	}

	async nextRound() {
		const roomCode = getRoomCode();
		await post(`/api/room/${roomCode}/next-round`);
	}

	async finishSession() {
		const roomCode = getRoomCode();
		const result = await post(`/api/room/${roomCode}/validate-finish-session`);

		if (!result.isValid) {
			// TODO: Should be a dialog.
			showWarning(result.errorMessage);
			return;
		}
	
		await post(`/api/room/${roomCode}/finish-session`);
	}
}