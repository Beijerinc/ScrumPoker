import { Controller } from '@hotwired/stimulus';
import { getUsername, getUserIcon, setUserIcon, getRoomCode, showWarning, showError } from '../app.js';
import { getComponent } from '@symfony/ux-live-component';

export default class extends Controller {
    static targets = [ "estimatePicker" ];

    async connect() {
		const roomCode = getRoomCode();

		// Can't get authorization and proxy through the web server to work. Not sure what's going on.
		// await this.post(`/api/room/${roomCode}/broadcast-connect`);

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
			case "theme_changed":
				const element = document.querySelector('#estimate-picker');
				const component = await getComponent(element);
				component.set('theme', data.theme);
				await component.render();
				break;
		}
	}

	async changeTheme(e) {
		const roomCode = getRoomCode();
		await this.post(`/api/room/${roomCode}/broadcast-theme-changed`, { theme: e.target.id, });
	}

	async post(uri, body) {
		try {
			const response = await fetch(uri, {
				method: 'POST',
				headers: {
					'Content-Type': 'application/json',
					'Accept': 'application/json'
				},
				body: JSON.stringify(body)
			});

			if (!response.ok) {
				showError("Error", error.message);
				return;
			}

			const responseText = await response.text();
			return responseText.trim() !== '' ? JSON.parse(responseText) : null;
		} catch (error) {
			showError("Unexpected Error", error.message);
		}
	}
}