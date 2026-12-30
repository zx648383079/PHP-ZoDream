<?php
declare(strict_types=1);
namespace Module\Chat\Service\Api;

use Module\Chat\Domain\Repositories\MessageRepository;

class MessageController extends Controller {

    public function indexAction(int $type, int $id, int $start_time = 0) {
        return $this->render(
            MessageRepository::getList($type, $id, $start_time)
        );
    }

    public function pingAction(int $start_time = 0, int $type = 0, int $id = 0) {
        return $this->render(
            MessageRepository::ping($start_time, $type, $id)
        );
    }

    public function sendAction(int $type, int $id, int $kind, string $content) {
        try {
            return $this->renderData(
                MessageRepository::send($type, $id, auth()->id(), $kind, $content)
            );
        } catch (\Exception $ex) {
            return $this->renderFailure($ex->getMessage());
        }
    }

    public function sendTextAction(int $type, int $id, string $content) {
        try {
            return $this->renderData(
                MessageRepository::sendText($type, $id, $content)
            );
        } catch (\Exception $ex) {
            return $this->renderFailure($ex->getMessage());
        }
    }

    public function sendImageAction(int $type, int $id) {
        try {
            return $this->renderData(
                MessageRepository::sendImage($type, $id)
            );
        } catch (\Exception $ex) {
            return $this->renderFailure($ex->getMessage());
        }
    }

    public function sendVideoAction(int $type, int $id) {
        try {
            return $this->renderData(
                MessageRepository::sendVideo($type, $id)
            );
        } catch (\Exception $ex) {
            return $this->renderFailure($ex->getMessage());
        }
    }

    public function sendAudioAction(int $type, int $id) {
        try {
            return $this->renderData(
                MessageRepository::sendAudio($type, $id)
            );
        } catch (\Exception $ex) {
            return $this->renderFailure($ex->getMessage());
        }
    }

    public function sendFileAction(int $type, int $id) {
        try {
            return $this->renderData(
                MessageRepository::sendFile($type, $id)
            );
        } catch (\Exception $ex) {
            return $this->renderFailure($ex->getMessage());
        }
    }

    public function revokeAction(int $type, int $id, int $message) {
        try {
            MessageRepository::revoke($message);
            return $this->renderData(true);
        } catch (\Exception $ex) {
            return $this->renderFailure($ex->getMessage());
        }
    }

    public function typingAction() {
        return $this->renderData(true);
    }
}