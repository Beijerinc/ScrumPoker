import './stimulus_bootstrap.js';
import './styles/app.css';
import 'bootstrap/dist/css/bootstrap.min.css';
import { Toast } from 'bootstrap';

export function getUsername() {
	return sessionStorage.getItem('username');
}

export function setUsername(username) {
	sessionStorage.setItem('username', username);
}

export function getUserIcon() {
	return sessionStorage.getItem('userIcon');
}

export function setUserIcon(userIcon) {
	sessionStorage.setItem('userIcon', userIcon);
}

export function getRoomCode() {
	return sessionStorage.getItem('roomCode');
}

export function setRoomCode(roomCode) {
	sessionStorage.setItem('roomCode', roomCode);
}

export function clearStorage() {
	sessionStorage.removeItem('username');
	sessionStorage.removeItem('userIcon');
	sessionStorage.removeItem('roomCode');
}

export async function get(uri) {
	try {
		const response = await fetch(uri, {
			method: 'GET',
			headers: {
				'Content-Type': 'application/json',
				'Accept': 'application/json',
				'X-GuestName': getUsername(),
			}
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

export async function post(uri, body) {
	try {
		const response = await fetch(uri, {
			method: 'POST',
			headers: {
				'Content-Type': 'application/json',
				'Accept': 'application/json',
				'X-GuestName': getUsername(),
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

function showToast(title, message, type) {
	const container = document.querySelector('#toast-container');
	const element = document.querySelector('#toast-template').firstElementChild.cloneNode(true);

	element.querySelector('.toast-header strong').textContent = title;
	element.querySelector('.toast-body').textContent = message;
	element.classList.add(`text-bg-${type}`);
	element.classList.remove('show');

	container.appendChild(element);

	const toast = new Toast(element, { autohide: true, delay: 4000, });

	element.addEventListener('hidden.bs.toast', () => {
		toast.dispose();
		element.remove();
	});

	toast.show();
}

export function showWarning(title, message) {
	showToast(title, message, "warning");
}

export function showError(title, message) {
	showToast(title, message, "danger");
}
