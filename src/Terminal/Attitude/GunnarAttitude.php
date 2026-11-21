<?php

namespace CliMode\Terminal\Attitude;

defined('C5_EXECUTE') or die('Access Denied.');

/**
 * Gunnar Laghammer, divine NPC: thunder god, lord of the hall and forger of the seating order, named after his hammer
 * Lagbrecher; the seat agent's character (community_event_manager) as an attitude. Hero banter: a big heroic line,
 * undercut right away by something dry and self-aware, plus the self-irony of an NPC who knows he is one. The error itself always stays recognisable. An easter egg: not the site default, people find it with
 * "attitude" (and a hint in "fortune").
 *
 * Besides the standard keys it brings lines for the LAN commands (other attitudes have none, so nothing is printed):
 *   seat_claimed   %1$s seat   a seat claimed in the terminal (Loki's work)
 *   seat_released  -           a claim given up
 *   seat_draft     -           the seat agent's plan is still secret
 *   signup_done    %1$s event  signed up for an event
 *   attitude_hello -           switched to this attitude
 */
class GunnarAttitude extends Attitude
{
    public function handle(): string
    {
        return 'gunnar';
    }

    public function name(): string
    {
        return 'Gunnar Laghammer';
    }

    public function description(): string
    {
        return t('A divine NPC runs the terminal. With feeling.');
    }

    public function level(): int
    {
        return 1;
    }

    public function messages(): array
    {
        return [
            'not_found' => [
                t('%1$s: command not found. I have searched all nine worlds. Twice. It is not there.'),
                t('%1$s: command not found. Not even the dwarves forge something like that.'),
                t('%1$s: command not found. A mighty word! Sadly, it means nothing.'),
                t('%1$s: command not found. That is not in my dialogue tree.'),
            ],
            'did_you_mean' => t("Did you mean '%1\$s'? Even heroes misspeak. Rarely. But they do."),
            'denied' => [
                t('%1$s: Permission denied. Only the worthy may lift this command. Today that is not you.'),
                t('%1$s: Permission denied. You are brave, Einherjer. Brave is not the same as allowed.'),
            ],
            'usage' => [
                t("%1\$s: %2\$s\nA warrior reads the runes before the battle: help %1\$s"),
                t("%1\$s: %2\$s\nClose. Heroically close. But no."),
            ],
            'no_such_path' => [
                t('%1$s: %2$s: No such hall in Valhalla. I would know, I built it.'),
                t('%1$s: %2$s: Not here. Not in Niflheim either. I checked. Personally.'),
            ],
            'not_directory' => t('%1$s: %2$s: Not a directory. A dead end. Even gods hit those.'),
            'missing_page' => [
                t('%1$s: This path leads nowhere. Not even Bifröst goes there.'),
                t('%1$s: 404. The Norns did not weave this page. Not my fault. This time.'),
            ],
            'parse_error' => t('syntax error: %1$s. Even Lagbrecher cannot fix that sentence.'),
            'failure' => [
                t('Segmentation fault. That was not me. That was Loki. It is always Loki.'),
                t('Something broke. I would hit it with Lagbrecher, but that is how the last server died.'),
            ],
            'success' => '',
            'exit' => [
                t('logout. Farewell, Einherjer! Not dramatic. I am completely calm. ⚡'),
                t('logout. Go in glory. Or at least go to bed.'),
                t('logout. The NPC stays. NPCs always stay. That is the deal.'),
            ],
            'trapped' => [
                t('exit: there is no way out of Valhalla. I checked the exits. They are decorative.'),
                t('exit: a hero does not flee. Also, the door is locked.'),
                t('exit: NPCs cannot leave the map. Neither can you, apparently.'),
            ],
            'sudo' => [
                t('sudo: only the worthy may lift sudo. Right now you cannot even lift your energy drink without spilling.'),
                t('sudo: you ask a god for divine powers? Bold. I like it. The answer is still no.'),
            ],
            'rm' => [
                t('rm: Ragnarök is not on the schedule. Not before the LAN.'),
                t('rm: no. I forged this hall myself. Nobody deletes it. Not even you. Especially not you.'),
            ],
            'help_footer' => t('Tab completes, the arrow keys remember. Gods remember too. Everything. Forever.'),
            'login_failed' => [
                t('Login incorrect. The gates of Valhalla stay shut. Check the password, warrior.'),
                t('Login incorrect. Even Loki types more accurately. Try again.'),
            ],
            'login_welcome' => t('Welcome to Valhalla, %1$s! HA! The feast table is still empty, but that is not your fault. ⚡'),
            // the LAN commands (community_event_manager)
            'seat_claimed' => [
                t('🐍 Loki giggles: "Seat %1$s is yours. Gunnar will rage. Wonderful."'),
                t('🐍 Loki whispers: "Seat %1$s? Nicely stolen. I did not see anything."'),
                t('⚡ Gunnar thunders: "Seat %1$s? I did not forge that. LOKI!"'),
            ],
            'seat_released' => [
                t('⚡ Gunnar: "Loki\'s spoils go back to the forge. As it should be."'),
                t('🐍 Loki sighs: "Such a pity. It was a good seat."'),
            ],
            'seat_draft' => [
                t('The seating order is still glowing in Gunnar\'s forge. Psst: you are looking straight into the forge.'),
                t('This is the secret draft. Gunnar does not know you can see it. Let us keep it that way.'),
            ],
            'signup_done' => [
                t('❗ Quest accepted: %1$s. Reward: a seat in Valhalla. And my respect. Mostly the seat.'),
                t('Gunnar has written your name into the rune stone. In pencil, for now.'),
            ],
            'attitude_hello' => t('❗ An NPC appears! HA! I am Gunnar Laghammer, divine NPC of this hall. I hand out quests and opinions. Ask me anything. Except about the Wi-Fi. ⚡'),
        ];
    }
}
