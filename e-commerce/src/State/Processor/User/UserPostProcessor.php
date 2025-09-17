<?php

namespace App\State\Processor\User;

use App\Dto\UserDto;
use App\DataTransformer\Api\User\UserPostDataTransformer;
use App\State\Processor\User\PersistProcessorInterface;
use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProcessorInterface;
use App\Service\MailerService;
use App\Service\UserService;

class UserPostProcessor implements PersistProcessorInterface
{
    public function __construct(
        private UserPostDataTransformer $userDataTransformer,
        private ProcessorInterface $persistProcessor,
        private MailerService $mailerService,
        private UserService $userService
    )
    {}

    public function process(
        mixed $data, 
        Operation $operation, 
        array $uriVariables = [], 
        array $context = []
    )
    {
        if (!$data instanceof UserDto) {
            return $data;
        }

        $user = $this->userDataTransformer->transform($data);

    	$this->persistProcessor->process($user, $operation, $uriVariables, $context);

        $url = $this->userService->generateUrl($user);

        $this->mailerService->sendEmail(
            $user->getEmail(),
            'Thanks for signing up!',
            'auth/emails/signup.html.twig',
            $context = [
                'expiration_date' => new \DateTime('+7 days'),
                'url' => $url
            ]
        );

        return $user;
    }
}
