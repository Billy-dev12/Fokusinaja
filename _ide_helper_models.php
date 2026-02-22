<?php

// @formatter:off
// phpcs:ignoreFile
/**
 * A helper file for your Eloquent Models
 * Copy the phpDocs from this file to the correct Model,
 * And remove them from this file, to prevent double declarations.
 *
 * @author Barry vd. Heuvel <barryvdh@gmail.com>
 */


namespace App\Models{
/**
 * @property int $id
 * @property int $user_id
 * @property string $message
 * @property string $response
 * @property int $processed
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\User $user
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AIChatLog newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AIChatLog newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AIChatLog query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AIChatLog whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AIChatLog whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AIChatLog whereMessage($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AIChatLog whereProcessed($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AIChatLog whereResponse($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AIChatLog whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AIChatLog whereUserId($value)
 */
	class AIChatLog extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property string $name
 * @property string|null $description
 * @property string|null $icon
 * @property int $xp_bonus
 * @property string $condition_type
 * @property int $condition_value
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\User> $users
 * @property-read int|null $users_count
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Badge newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Badge newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Badge query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Badge whereConditionType($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Badge whereConditionValue($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Badge whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Badge whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Badge whereIcon($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Badge whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Badge whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Badge whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Badge whereXpBonus($value)
 */
	class Badge extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property int $user_id
 * @property int|null $task_id
 * @property string $start_time
 * @property string|null $end_time
 * @property string $status
 * @property int $minutes_focused
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Task|null $task
 * @property-read \App\Models\User $user
 * @method static \Illuminate\Database\Eloquent\Builder<static>|FocusSession newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|FocusSession newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|FocusSession query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|FocusSession whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|FocusSession whereEndTime($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|FocusSession whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|FocusSession whereMinutesFocused($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|FocusSession whereStartTime($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|FocusSession whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|FocusSession whereTaskId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|FocusSession whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|FocusSession whereUserId($value)
 */
	class FocusSession extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property string $name
 * @property string $color_hex
 * @property string|null $icon
 * @property string|null $background_path
 * @property string $suggestion_text
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\User> $users
 * @property-read int|null $users_count
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Mood newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Mood newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Mood query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Mood whereBackgroundPath($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Mood whereColorHex($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Mood whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Mood whereIcon($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Mood whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Mood whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Mood whereSuggestionText($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Mood whereUpdatedAt($value)
 */
	class Mood extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property string $name
 * @property string|null $description
 * @property string $type
 * @property int $price
 * @property array<array-key, mixed>|null $payload
 * @property bool $is_active
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ShopItem newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ShopItem newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ShopItem query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ShopItem whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ShopItem whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ShopItem whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ShopItem whereIsActive($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ShopItem whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ShopItem wherePayload($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ShopItem wherePrice($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ShopItem whereType($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ShopItem whereUpdatedAt($value)
 */
	class ShopItem extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property int $task_id
 * @property string $title
 * @property string $status
 * @property int $xp_reward
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Task $task
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SubTask newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SubTask newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SubTask query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SubTask whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SubTask whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SubTask whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SubTask whereTaskId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SubTask whereTitle($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SubTask whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SubTask whereXpReward($value)
 */
	class SubTask extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property int $user_id
 * @property string $title
 * @property string|null $description
 * @property \Illuminate\Support\Carbon|null $deadline
 * @property string $priority
 * @property string $status
 * @property int $xp_reward
 * @property int|null $parent_id
 * @property int $is_generated
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read Task|null $parent
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\SubTask> $subtasks
 * @property-read int|null $subtasks_count
 * @property-read \App\Models\User $user
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Task newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Task newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Task query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Task whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Task whereDeadline($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Task whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Task whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Task whereIsGenerated($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Task whereParentId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Task wherePriority($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Task whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Task whereTitle($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Task whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Task whereUserId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Task whereXpReward($value)
 */
	class Task extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property string $name
 * @property string $email
 * @property \Illuminate\Support\Carbon|null $email_verified_at
 * @property string $password
 * @property int $f_coins
 * @property string|null $custom_theme_color
 * @property string|null $remember_token
 * @property int|null $current_mood_id
 * @property int $level
 * @property int $xp
 * @property int $streak_count
 * @property string|null $last_activity_date
 * @property array<array-key, mixed>|null $inventory
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property string|null $current_mode
 * @property int $daily_ai_chats
 * @property string|null $last_ai_chat_date
 * @property int $is_ai_unlimited
 * @property-read \App\Models\UserAIMemory|null $aiMemory
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Badge> $badges
 * @property-read int|null $badges_count
 * @property-read \App\Models\Mood|null $currentMood
 * @property-read mixed $streak_character
 * @property-read mixed $streak_message
 * @property-read \Illuminate\Notifications\DatabaseNotificationCollection<int, \Illuminate\Notifications\DatabaseNotification> $notifications
 * @property-read int|null $notifications_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\UserItem> $shopItems
 * @property-read int|null $shop_items_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Task> $tasks
 * @property-read int|null $tasks_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \Laravel\Sanctum\PersonalAccessToken> $tokens
 * @property-read int|null $tokens_count
 * @method static \Database\Factories\UserFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereCurrentMode($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereCurrentMoodId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereCustomThemeColor($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereDailyAiChats($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereEmail($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereEmailVerifiedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereFCoins($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereInventory($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereIsAiUnlimited($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereLastActivityDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereLastAiChatDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereLevel($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User wherePassword($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereRememberToken($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereStreakCount($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereXp($value)
 */
	class User extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property int $user_id
 * @property string|null $personality_type
 * @property string|null $weakness
 * @property string|null $strongest_time
 * @property string|null $distraction_pattern
 * @property string|null $interests
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\User $user
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserAIMemory newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserAIMemory newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserAIMemory query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserAIMemory whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserAIMemory whereDistractionPattern($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserAIMemory whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserAIMemory whereInterests($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserAIMemory wherePersonalityType($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserAIMemory whereStrongestTime($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserAIMemory whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserAIMemory whereUserId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserAIMemory whereWeakness($value)
 */
	class UserAIMemory extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property int $user_id
 * @property int $shop_item_id
 * @property int $quantity
 * @property string $purchased_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\ShopItem $item
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserItem newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserItem newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserItem query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserItem whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserItem whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserItem wherePurchasedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserItem whereQuantity($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserItem whereShopItemId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserItem whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserItem whereUserId($value)
 */
	class UserItem extends \Eloquent {}
}

