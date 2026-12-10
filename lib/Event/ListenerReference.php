<?php

namespace ICanBoogie\Event;

/**
 * A reference to a service method that acts as an event listener.
 */
final readonly class ListenerReference
{
    /**
     * @param array{ id: non-empty-string, method: non-empty-string } $an_array
     */
    public static function __set_state(array $an_array): self
    {
        return new self($an_array['id'], $an_array['method']);
    }

    /**
     * @param non-empty-string $id
     *     Service identifier.
     * @param non-empty-string $method
     *     Method name on the resolved service.
     */
    public function __construct(
        public string $id,
        public string $method = '__invoke',
    ) {
    }
}
