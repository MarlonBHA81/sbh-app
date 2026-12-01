<?php

namespace App\Exceptions;

use RuntimeException;

/**
 * A social sign-in matched an existing account by email, but ownership of
 * that email is not proven on both sides, so the accounts are not linked.
 * Linking anyway would let whoever pre-registered the address (unverified)
 * take over the OAuth user's account, or vice versa.
 */
class SocialEmailConflict extends RuntimeException {}
