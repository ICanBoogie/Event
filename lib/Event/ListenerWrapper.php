<?php

namespace ICanBoogie\Event;

/**
 * A callable that wraps an underlying listener (for example, a lazy service reference).
 *
 * When {@see \ICanBoogie\EventCollection} profiles a call, it unwraps the wrapper to record the
 * underlying listener rather than the wrapper itself.
 */
interface ListenerWrapper
{
    /**
     * Returns the underlying listener, or `null` if it has not been resolved.
     */
    public function unwrap(): ?callable;
}
