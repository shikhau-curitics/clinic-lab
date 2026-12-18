# Day 1: Collections (LINQ-style) in tinker

Run with `php artisan tinker`. Each query has the C# LINQ version above it.

## Setup: 20 fake patients

```php
$plans = ['Medicare Advantage', 'Medicaid', 'Commercial'];

$patients = collect(range(1, 20))->map(fn (int $i): array => [
    'id' => $i,
    'name' => fake()->name(),
    'age' => fake()->numberBetween(18, 95),
    'plan' => fake()->randomElement($plans),
    'risk_score' => fake()->randomFloat(3, 0.3, 4.5),
    'open_gaps' => fake()->numberBetween(0, 6),
]);
```

## 1. Count members aged 65+

```php
// members.Where(m => m.Age >= 65).Count()
$patients->where('age', '>=', 65)->count();
```

Result: `7`

## 2. Top 5 names by risk score (risk >= 2)

```php
// members.Where(m => m.RiskScore >= 2).OrderByDescending(m => m.RiskScore).Select(m => m.Name).Take(5)
$patients->filter(fn (array $p): bool => $p['risk_score'] >= 2.0)
    ->sortByDesc('risk_score')
    ->pluck('name')
    ->take(5)
    ->values();
```

Note: without `->values()` the result keeps the original keys (for example 0, 1, 5, 7). That list turns into a JSON object instead of an array. `values()` renumbers the keys 0..n.

## 3. Group by plan: count and average risk

```php
// members.GroupBy(m => m.Plan).Select(g => new { Plan = g.Key, Count = g.Count(), AvgRisk = g.Average(x => x.RiskScore) })
$patients->groupBy('plan')->map(fn ($group): array => [
    'count' => $group->count(),
    'avg_risk' => round($group->avg('risk_score'), 3),
]);
```

Result: three keys, one per plan.

## 4. Total open gaps

```php
// members.Sum(m => m.OpenGaps)
$patients->sum('open_gaps');
```

Result: `62`

## TODO 1: Seniors (65+) and the rest

```php
// var seniors = members.Where(m => m.Age >= 65); var others = members.Where(m => m.Age < 65);
[$seniors, $others] = $patients->partition(fn (array $p): bool => $p['age'] >= 65);
$seniors->count();
$others->count();
```

Result: `7` seniors, `13` others. `partition()` returns two collections in one pass.

## TODO 2: Dictionary id => name

```php
// members.ToDictionary(m => m.Id, m => m.Name)
$patients->pluck('name', 'id');
```

Result: ...

## TODO 3: Oldest Medicaid patient, or null

```php
// members.Where(m => m.Plan == "Medicaid").OrderByDescending(m => m.Age).FirstOrDefault()
$patients->where('plan', 'Medicaid')->sortByDesc('age')->first();
```

Result: ...

Note: `first()` returns `null` when nothing matches, like `FirstOrDefault()`.
