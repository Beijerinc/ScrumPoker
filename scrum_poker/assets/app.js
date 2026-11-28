import './stimulus_bootstrap.js';
import './styles/app.css';
import 'bootstrap/dist/css/bootstrap.min.css';
import 'bootstrap';

function getUsername() {
	return sessionStorage.getItem('username');
}

function setUsername(username) {
	sessionStorage.setItem('username', username);
}

function getUserIcon() {
	return sessionStorage.getItem('userIcon');
}

function setUserIcon(userIcon) {
	sessionStorage.setItem('userIcon', userIcon);
}

function getRoomCode() {
	return sessionStorage.getItem('roomCode');
}

function setRoomCode(roomCode) {
	sessionStorage.setItem('roomCode', roomCode);
}

function clearStorage() {
	sessionStorage.removeItem('username');
	sessionStorage.removeItem('userIcon');
	sessionStorage.removeItem('roomCode');
}

function showToast(title, message, type) {
	const container = document.querySelector('#toast-container');
	const element = document.querySelector('#toast-template').firstElementChild.cloneNode(true);

	element.querySelector('.toast-header strong').textContent = title;
	element.querySelector('.toast-body').textContent = message;
	element.classList.add(`text-bg-${type}`);

	container.appendChild(element);

	const toast = new Toast(element, { autohide: true, delay: 5000, });

	element.addEventListener('hidden.bs.toast', () => {
		toast.dispose();
		element.remove();
	});

	toast.show();
}

showToast("My title", "My message", "success");
