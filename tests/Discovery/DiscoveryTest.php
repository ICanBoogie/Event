<?php

namespace Test\ICanBoogie\Discovery;

use ICanBoogie\Event\ConfigBuilder;
use ICanBoogie\Event\ListenerReference;
use PHPUnit\Framework\TestCase;
use Test\ICanBoogie\Sample\SampleSender;

final class DiscoveryTest extends TestCase
{
    /**
     * @var array<non-empty-string, (callable|ListenerReference)[]>
     */
    private array $listeners;

    protected function setUp(): void
    {
        parent::setUp();

        $this->listeners = new ConfigBuilder()->enable_discovery()->build()->listeners;
    }

    public function test_discovery(): void
    {
        $this->assertEqualsCanonicalizing(
            [
                // Static method, invokable service, and named method on a service, without sender
                ShippedEvent::class => [
                    [ StaticListeners::class, 'on_shipped' ],
                    new ListenerReference(DispatchService::class),
                    new ListenerReference(DispatchService::class, 'on_shipped'),
                ],
                // Static method with a sender class, and invokable service with a custom reference
                ShippedEvent::for(Courier::class) => [
                    [ StaticListeners::class, 'on_shipped_by_courier' ],
                    new ListenerReference('audit'),
                ],
                // Static method with a sender interface
                ShippedEvent::for(Trackable::class) => [
                    [ StaticListeners::class, 'on_shipped_by_trackable' ],
                ],
                // Invokable services, with and without sender
                SampleSender\BeforeActionEvent::for(SampleSender::class) => [
                    new ListenerReference(ListenerServiceWithSender::class),
                ],
                SampleSender\BeforeActionEvent::class => [
                    new ListenerReference(ListenerServiceWithoutSender::class),
                ],
            ],
            $this->listeners
        );
    }

    public function test_discovery_is_disabled_by_default(): void
    {
        $this->assertSame([], new ConfigBuilder()->build()->listeners);
    }

    public function test_disable_discovery(): void
    {
        $config = new ConfigBuilder()
            ->enable_discovery()
            ->disable_discovery()
            ->build();

        $this->assertSame([], $config->listeners);
    }

    public function test_discovered_listeners_follow_the_listeners_attached_explicitly(): void
    {
        $explicit = [ self::class, 'explicit_listener' ];
        $config = new ConfigBuilder()
            ->enable_discovery()
            ->attach(ShippedEvent::class, $explicit)
            ->build();

        $this->assertSame($explicit, $config->listeners[ShippedEvent::class][0]);
        $this->assertCount(4, $config->listeners[ShippedEvent::class]);
    }

    public function test_building_twice_does_not_attach_the_discovered_listeners_twice(): void
    {
        $builder = new ConfigBuilder()->enable_discovery();

        $this->assertEquals($builder->build(), $builder->build());
    }

    public static function explicit_listener(ShippedEvent $event): void
    {
    }
}
