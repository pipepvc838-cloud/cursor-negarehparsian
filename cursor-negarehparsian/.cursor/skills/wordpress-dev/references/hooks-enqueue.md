# Hooks & Enqueue (load on demand)

## Hooks

Find existing action/filter before override. Set priority consciously. Gate by context (`is_front_page`, `is_page`, `is_singular`, language helpers). Prefer `add_action`/`add_filter` over template forks.

## Enqueue

Register/enqueue in child theme only where used. Depend on correct handles; avoid blocking LCP with noncritical JS. Prefer defer/conditional patterns already in project. Do not dequeue critical parent styles without evidence.
