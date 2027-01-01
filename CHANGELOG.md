# Changelog

## Unreleased

- Fixed: a verification could be sent twice, although retries were off, when the
  server closed a kept connection before answering. Every verification now uses
  a connection of its own (#1).
- Fixed: with `timeout: 0.0`, a verification running longer than 60 seconds was
  aborted. A connection without any data is now given up after 360 seconds, longer
  than any validation timeout (#2).
- Fixed: an empty key or address and invalid options throw an
  `InvalidArgumentException` that implements `ByteplantException`, as documented.
  It extends PHP's `\InvalidArgumentException`, so existing handlers still
  work (#3).

## 0.1.0

- First release: real-time verification of one address (`EmailValidator::verify()`),
  all documented result codes with category, retry mark and texts, exceptions for
  an invalid key or depleted balance (`119`), the rate limit (`118`), HTTP and
  network errors.
