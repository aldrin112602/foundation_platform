import type { ClassValue } from "clsx"
import type { Ref } from "vue"
import { clsx } from "clsx"
import { twMerge } from "tailwind-merge"

export function cn(...inputs: ClassValue[]) {
  return twMerge(clsx(inputs))
}

export function valueUpdater<T>(updaterOrValue: T | ((old: T) => T), ref: Ref<T>) {
  if (typeof updaterOrValue === "function") {
    const update = updaterOrValue as (old: T) => T

    ref.value = update(ref.value)

    return
  }

  ref.value = updaterOrValue
}
