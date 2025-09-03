db:
	bin/console doctrine:database:drop --force
	bin/console doctrine:database:create
	bin/console doctrine:migrations:migrate -n

messenger:
	bin/console messenger:setup-transport

messenger-consume-events:
	bin/console messenger:consume async_events -v

messenger-consume-commands:
	bin/console messenger:consume async_commands -v

test:
	php bin/phpunit --testsuite all
