# Changelog

## Unreleased

- Fixed: a verification could be sent twice, although retries were off, when the
  server closed a kept connection before answering. Every verification now uses
  a connection of its own (#1).

## 0.1.0

- First release: real-time verification of one address (`EmailValidator::verify()`),
  all documented result codes with category, retry mark and texts, exceptions for
  an invalid key or depleted balance (`119`), the rate limit (`118`), HTTP and
  network errors.
