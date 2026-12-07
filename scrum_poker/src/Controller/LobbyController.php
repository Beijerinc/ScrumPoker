<?php
namespace App\Controller;

use App\Model\RoomValidationRequest;
use App\Model\RoomValidationResult;
use App\Repository\GuestRepository;
use App\Repository\RoomRepository;
use App\Repository\RoundRepository;
use App\Service\EventService;
use Doctrine\ORM\EntityManagerInterface;
use Error;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Cookie;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\MapRequestPayload;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Serializer\SerializerInterface;

#[Route('/api/lobby')]
class LobbyController extends AbstractController
{
	private static array $emojis = [
		// Smileys & faces
		'😀', '😃', '😄', '😁', '😆', '😅', '🤣', '😂',
		'🙂', '🙃', '🫠', '😉', '😊', '😇', '🥰', '😍',
		'🤩', '😘', '😗', '☺️', '😚', '😙', '🥲', '😋',
		'😛', '😜', '🤪', '😝', '🤑', '🤗', '🤭', '🫢',
		'🫣', '🤫', '🤔', '🫡', '🤐', '🤨', '😐', '😑',
		'😶', '🫥', '😶‍🌫️', '😏', '😒', '🙄', '😬', '😮‍💨',
		'🤥', '🫨', '🙂‍↔️', '🙂‍↕️', '😌', '😔', '😪', '🤤',
		'😴', '😷', '🤒', '🤕', '🤢', '🤮', '🤧', '🥵',
		'🥶', '🥴', '😵', '😵‍💫', '🤯', '🤠', '🥳', '🥸',
		'😎', '🤓', '🧐', '😕', '🫤', '😟', '🙁', '☹️',
		'😮', '😯', '😲', '😳', '🥺', '🥹', '😦', '😧',
		'😨', '😰', '😥', '😢', '😭', '😱', '😖', '😣',
		'😞', '😓', '😩', '😫', '🥱', '😤', '😡', '😠',
		'🤬', '😈', '👿', '💀', '☠️', '💩', '🤡', '👹',
		'👺', '👻', '👽', '👾', '🤖', '🎃', '😺', '😸',
		'😹', '😻', '😼', '😽', '🙀', '😿', '😾',

		// People & professions (default yellow appearance)
		'👶', '🧒', '👦', '👧', '🧑', '👨', '👩', '🧓',
		'👴', '👵', '🙍', '🙎', '🙅', '🙆', '💁', '🙋',
		'🧏', '🙇', '🤦', '🤷', '🧑‍⚕️', '👨‍⚕️', '👩‍⚕️',
		'🧑‍🎓', '👨‍🎓', '👩‍🎓', '🧑‍🏫', '👨‍🏫', '👩‍🏫',
		'🧑‍⚖️', '👨‍⚖️', '👩‍⚖️', '🧑‍🌾', '👨‍🌾', '👩‍🌾',
		'🧑‍🍳', '👨‍🍳', '👩‍🍳', '🧑‍🔧', '👨‍🔧', '👩‍🔧',
		'🧑‍🏭', '👨‍🏭', '👩‍🏭', '🧑‍💼', '👨‍💼', '👩‍💼',
		'🧑‍🔬', '👨‍🔬', '👩‍🔬', '🧑‍💻', '👨‍💻', '👩‍💻',
		'🧑‍🎤', '👨‍🎤', '👩‍🎤', '🧑‍🎨', '👨‍🎨', '👩‍🎨',
		'🧑‍✈️', '👨‍✈️', '👩‍✈️', '🧑‍🚀', '👨‍🚀', '👩‍🚀',
		'🧑‍🚒', '👨‍🚒', '👩‍🚒', '🕵️', '💂', '🥷',
		'👮', '👷', '🤴', '👸', '👳', '👲', '🧙',
		'🧝', '🧛', '🧟', '🧞', '🧜', '🧚', '🤵',
		'👰', '🤰', '🫃', '🫄', '🤱', '🧑‍🍼',

		// Animals
		'🐵', '🙈', '🙉', '🙊', '🐒', '🦍', '🦧',
		'🐶', '🐕', '🦮', '🐕‍🦺', '🐩', '🐺', '🦊',
		'🦝', '🐱', '🐈', '🦁', '🐯', '🐅', '🐆',
		'🐴', '🫎', '🫏', '🐎', '🦄', '🦓', '🦌',
		'🦬', '🐮', '🐂', '🐃', '🐄', '🐷', '🐖',
		'🐗', '🐽', '🐏', '🐑', '🐐', '🐪', '🐫',
		'🦙', '🦒', '🐘', '🦣', '🦏', '🦛', '🐭',
		'🐁', '🐀', '🐹', '🐰', '🐇', '🐿️', '🦫',
		'🦔', '🦇', '🐻', '🐻‍❄️', '🐨', '🐼', '🦥',
		'🦦', '🦨', '🦘', '🦡', '🐾', '🦃', '🐔',
		'🐓', '🐣', '🐤', '🐥', '🐦', '🐧', '🕊️',
		'🦅', '🦆', '🦢', '🦉', '🦤', '🪶', '🦩',
		'🦚', '🦜', '🐸', '🐊', '🐢', '🦎', '🐍',
		'🐲', '🐉', '🦕', '🦖', '🐳', '🐋', '🐬',
		'🦭', '🐟', '🐠', '🐡', '🦈', '🐙', '🐚',
		'🪸', '🦀', '🦞', '🦐', '🦑', '🪼', '🐌',
		'🦋', '🐛', '🐜', '🐝', '🪲', '🐞', '🦗',
		'🪳', '🕷️', '🕸️', '🦂', '🦟', '🪰', '🪱',

		// Food & drink
		'🍏', '🍎', '🍐', '🍊', '🍋', '🍋‍🟩', '🍌',
		'🍉', '🍇', '🍓', '🫐', '🍈', '🍒', '🍑',
		'🥭', '🍍', '🥥', '🥝', '🍅', '🍆', '🥑',
		'🥦', '🥬', '🥒', '🌶️', '🫑', '🌽', '🥕',
		'🫒', '🧄', '🧅', '🥔', '🍠', '🥐', '🥯',
		'🍞', '🥖', '🥨', '🧀', '🥚', '🍳', '🥞',
		'🧇', '🥓', '🥩', '🍗', '🍖', '🌭', '🍔',
		'🍟', '🍕', '🫓', '🥪', '🥙', '🧆', '🌮',
		'🌯', '🫔', '🥗', '🥘', '🫕', '🥫', '🍝',
		'🍜', '🍲', '🍛', '🍣', '🍱', '🥟', '🦪',
		'🍤', '🍙', '🍚', '🍘', '🍥', '🥠', '🥮',
		'🍢', '🍡', '🍧', '🍨', '🍦', '🥧', '🧁',
		'🍰', '🎂', '🍮', '🍭', '🍬', '🍫', '🍿',
		'🍩', '🍪', '🌰', '🥜', '🍯', '🥛', '☕',
		'🫖', '🍵', '🧃', '🥤', '🧋', '🍶', '🍺',
		'🍻', '🥂', '🍷', '🥃', '🍸', '🍹', '🧉',

		// Sports & activities
		'⚽', '🏀', '🏈', '⚾', '🥎', '🎾', '🏐',
		'🏉', '🥏', '🎱', '🪀', '🏓', '🏸', '🏒',
		'🏑', '🥍', '🏏', '🪃', '🥅', '⛳', '🪁',
		'🏹', '🎣', '🤿', '🥊', '🥋', '🎽', '🛹',
		'🛼', '🛷', '⛸️', '🥌', '🎿', '⛷️', '🏂',
		'🏋️', '🤼', '🤸', '⛹️', '🤺', '🤾', '🏌️',
		'🏇', '🧘', '🏄', '🏊', '🤽', '🚣', '🧗',
		'🚵', '🚴', '🏆', '🥇', '🥈', '🥉', '🏅',
		'🎖️', '🎯', '🎳', '🎮', '🕹️', '🎲', '♟️',
		'🎭', '🎨', '🎬', '🎤', '🎧', '🎼', '🎹',
		'🥁', '🪘', '🎷', '🎺', '🎸', '🪕', '🎻',
		'🪇', '🎪', '🎟️', '🎫',

		// Vehicles & travel
		'🚗', '🚕', '🚙', '🚌', '🚎', '🏎️', '🚓',
		'🚑', '🚒', '🚐', '🛻', '🚚', '🚛', '🚜',
		'🛵', '🏍️', '🛺', '🚲', '🛴', '🛞', '🚨',
		'🚔', '🚍', '🚘', '🚖', '🚡', '🚠', '🚟',
		'🚃', '🚋', '🚞', '🚝', '🚄', '🚅', '🚈',
		'🚂', '🚆', '🚇', '🚊', '🚉', '✈️', '🛫',
		'🛬', '🛩️', '💺', '🚁', '🚟', '🚀', '🛸',
		'🚢', '⛵', '🛶', '🛥️', '🛳️', '⛴️',

		// Nature & weather
		'🌵', '🌲', '🌳', '🌴', '🪵', '🌱', '🌿',
		'☘️', '🍀', '🎍', '🪴', '🎋', '🍃', '🍂',
		'🍁', '🍄', '🌾', '💐', '🌷', '🌹', '🥀',
		'🪻', '🪷', '🌺', '🌸', '🌼', '🌻', '🌞',
		'🌝', '🌛', '🌜', '🌚', '🌕', '🌖', '🌗',
		'🌘', '🌑', '🌒', '🌓', '🌔', '🌙', '🌍',
		'🌎', '🌏', '🪐', '💫', '⭐', '🌟', '✨',
		'🌠', '☀️', '🌤️', '⛅', '🌥️', '☁️', '🌦️',
		'🌧️', '⛈️', '🌩️', '🌨️', '❄️', '☃️', '⛄',
		'🌬️', '💨', '🌪️', '🌈', '🌊', '🔥', '💧',

		// Objects & miscellaneous guest avatars
		'👑', '💎', '🔮', '🧸', '🪆', '🎩', '🪄',
		'🪅', '🎈', '🎉', '🎊', '🎁', '🎀', '🪩',
		'🪅', '🧩', '🪄', '🛎️', '🔔', '🪇', '🪈',
		'💻', '🖥️', '⌨️', '🖱️', '📱', '📷', '📸',
		'📹', '🎥', '📺', '📻', '⏰', '⌚', '⏱️',
		'🧭', '🔭', '🔬', '🧪', '🧬', '🦠', '💊',
		'🩺', '🩻', '🩹', '🧯', '🛠️', '⚙️', '🔧',
		'🔨', '🪓', '🪚', '🔩', '🧰', '🪛', '🧲',
		'🧱', '🪜', '🧳', '🎒', '👜', '👓', '🕶️',
		'🥽', '🧢', '👒', '🎓', '🪖', '⛑️', '👑',
	];

    public function __construct(
		private SerializerInterface $serializer,
		private EntityManagerInterface $entityManager,
		private RoomRepository $roomRepository,
		private RoundRepository $roundRepository,
		private GuestRepository $guestRepository,
		private EventService $eventService
    ) {}

	#[Route('/validate-join', name: 'validate-join', methods: ['POST'])]
	public function validateJoin( #[MapRequestPayload] RoomValidationRequest $model, Request $request): Response
	{
		$result = new RoomValidationResult();

		try
		{
			$result->username = $model->username;
			$result->userIcon = $this->generateGuestIcon($model->userIcon);

			if ($result->username === null || trim($result->username) === '')
			{
				throw new Error('The guest must have a name.');
			}

			$existingRoomCode = $this->roomRepository->getExistingRoomCode($model->roomCode);

			if ($existingRoomCode === null)
			{
				throw new Error('Failed to join this room: it doesn\'t exist.');
			}

			$result->roomCode = $existingRoomCode;

			if ($this->guestRepository->existsAndActive($result->roomCode, $result->username))
			{
				throw new Error('Failed to join this room: there is already a guest with this name active in the room.');
			}

			$newGuest = $this->guestRepository->createGuest($result->roomCode, $result->username, $result->userIcon);

			$this->entityManager->persist($newGuest);
			$this->entityManager->flush();

			$result->isValid = true;

			$this->eventService->broadcastGuestsChanged($result->roomCode);

			$response = new Response($this->serializer->serialize($result, 'json'));
			$response->headers->setCookie(Cookie::create('guest_name')->
				withValue($result->username)->
				withHttpOnly(true)->
				withSecure($request->isSecure())->
				withSameSite(Cookie::SAMESITE_LAX)
			);
			$response->headers->setCookie(Cookie::create('is_host')->
				withValue(false)->
				withHttpOnly(true)->
				withSecure($request->isSecure())->
				withSameSite(Cookie::SAMESITE_LAX)
			);
			return $response;
		}
		catch (Error $e)
		{
			$result->isValid = false;
			$result->errorMessage = $e->getMessage();

			return new Response($this->serializer->serialize($result, 'json'));
		}
	}

	#[Route('/validate-create', name: 'validate-create', methods: ['POST'])]
	public function validateCreate( #[MapRequestPayload] RoomValidationRequest $model, Request $request): Response
	{
		$result = new RoomValidationResult();

		try
		{
			$result->username = $model->username;
			$result->userIcon = $this->generateGuestIcon($model->userIcon);

			if ($result->username === null || trim($result->username) === '')
			{
				throw new Error('The guest must have a name.');
			}

			$result->roomCode = $this->generateAvailabeRoomCode(strtoupper($model->roomCode ?? ''));
			$newRoom = $this->roomRepository->createRoom($result->roomCode);
			$firstRound = $this->roundRepository->ensureNextRound($result->roomCode);
			$newGuest = $this->guestRepository->createHost($result->roomCode, $result->username, $result->userIcon);

			$this->entityManager->persist($newRoom);
			$this->entityManager->persist($firstRound);
			$this->entityManager->persist($newGuest);
			$this->entityManager->flush();

			$result->isValid = true;

			$response = new Response($this->serializer->serialize($result, 'json'));
			$response->headers->setCookie(Cookie::create('guest_name')->
				withValue($result->username)->
				withHttpOnly(true)->
				withSecure($request->isSecure())->
				withSameSite(Cookie::SAMESITE_LAX)
			);
			$response->headers->setCookie(Cookie::create('is_host')->
				withValue(true)->
				withHttpOnly(true)->
				withSecure($request->isSecure())->
				withSameSite(Cookie::SAMESITE_LAX)
			);
			return $response;
		}
		catch (Error $e)
		{
			$result->isValid = false;
			$result->errorMessage = $e->getMessage();

			return new Response($this->serializer->serialize($result, 'json'));
		}
	}

	private function generateAvailabeRoomCode(?string $roomCode): string
	{
		$currentRoomCode = $roomCode === null || trim($roomCode) === '' ? $this->generateRoomCode() : $roomCode;
		$currentAttempt = 0;

		while ($currentAttempt < 20)
		{
			$existingRoomCode = $this->roomRepository->getExistingRoomCode($currentRoomCode);

			if ($existingRoomCode === null)
			{
				return $currentRoomCode;
			}

			$currentRoomCode = $this->generateRoomCode();
		}

		throw new Error('Could not generate an available room code.');
	}

	private function generateRoomCode(): string
	{
		$characters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';
		$code = '';

		for ($i = 0; $i < 4; $i++) {
			$code .= $characters[random_int(0, strlen($characters) - 1)];
		}

		return $code;
	}

	private function generateGuestIcon(?string $guestIcon): string
	{
		if ($guestIcon !== null && trim($guestIcon) !== '')
		{
			return $guestIcon;
		}

		return self::$emojis[random_int(0, count(self::$emojis) - 1)];
	}
}
