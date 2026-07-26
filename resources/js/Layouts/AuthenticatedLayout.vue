<script setup lang="ts">
import { computed, ref } from "vue";
import Dropdown from "@/Components/Dropdown.vue";
import DropdownLink from "@/Components/DropdownLink.vue";
import { Button } from "@/Components/ui/button";
import { Link, usePage } from "@inertiajs/vue3";
import {
  Activity,
  Bell,
  Boxes,
  ChevronDown,
  Database,
  Gauge,
  GitBranch,
  LayoutDashboard,
  Menu,
  Search,
  Settings,
  ShieldCheck,
  X,
} from "lucide-vue-next";

const showingNavigation = ref(false);
const user = usePage().props.auth.user!;

const navigation = computed(() => [
  {
    label: "Dashboard",
    href: route("dashboard"),
    active: route().current("dashboard"),
    icon: LayoutDashboard,
  },
  {
    label: "Pipelines",
    href: route("dashboard"),
    active: false,
    icon: GitBranch,
  },
  {
    label: "Permissions",
    href: route("dashboard"),
    active: false,
    icon: ShieldCheck,
  },
  {
    label: "Data Stores",
    href: route("dashboard"),
    active: false,
    icon: Database,
  },
  {
    label: "Systems",
    href: route("dashboard"),
    active: false,
    icon: Gauge,
  },
]);
</script>

<template>
  <div class="min-h-screen bg-background text-foreground">
    <aside
      class="fixed inset-y-0 left-0 z-40 hidden w-[240px] border-r border-border bg-card lg:flex lg:flex-col"
    >
      <div class="flex h-16 items-center gap-3 border-b border-border px-5">
        <div
          class="flex size-9 items-center justify-center rounded-md border border-primary/30 bg-primary/15 text-primary"
        >
          <Boxes class="size-5" />
        </div>
        <div class="min-w-0">
          <div class="truncate text-sm font-semibold">Foundation</div>
          <div class="font-mono text-[11px] text-muted-foreground">
            CORE-OPS
          </div>
        </div>
      </div>

      <nav class="flex-1 space-y-1 px-3 py-4">
        <Link
          v-for="item in navigation"
          :key="item.label"
          :href="item.href"
          :class="[
            'flex h-9 items-center gap-3 rounded-md px-3 text-sm transition-colors',
            item.active
              ? 'border border-primary/25 bg-primary/15 text-primary'
              : 'text-muted-foreground hover:bg-accent hover:text-foreground',
          ]"
        >
          <component :is="item.icon" class="size-4" />
          <span>{{ item.label }}</span>
        </Link>
      </nav>

      <div class="border-t border-border p-3">
        <Link
          :href="route('profile.edit')"
          class="flex h-9 items-center gap-3 rounded-md px-3 text-sm text-muted-foreground transition-colors hover:bg-accent hover:text-foreground"
        >
          <Settings class="size-4" />
          <span>Settings</span>
        </Link>
      </div>
    </aside>

    <div
      v-if="showingNavigation"
      class="fixed inset-0 z-50 bg-background/95 backdrop-blur lg:hidden"
    >
      <div class="flex h-16 items-center justify-between border-b border-border px-4">
        <div class="flex items-center gap-3">
          <div
            class="flex size-9 items-center justify-center rounded-md border border-primary/30 bg-primary/15 text-primary"
          >
            <Boxes class="size-5" />
          </div>
          <span class="text-sm font-semibold">Foundation</span>
        </div>
        <Button variant="ghost" size="icon" @click="showingNavigation = false">
          <X class="size-4" />
        </Button>
      </div>

      <nav class="space-y-1 p-4">
        <Link
          v-for="item in navigation"
          :key="item.label"
          :href="item.href"
          class="flex h-10 items-center gap-3 rounded-md px-3 text-sm text-muted-foreground hover:bg-accent hover:text-foreground"
          @click="showingNavigation = false"
        >
          <component :is="item.icon" class="size-4" />
          <span>{{ item.label }}</span>
        </Link>
      </nav>
    </div>

    <div class="lg:pl-[240px]">
      <header
        class="sticky top-0 z-30 border-b border-border bg-background/90 backdrop-blur"
      >
        <div class="flex h-16 items-center gap-4 px-4 sm:px-6 lg:px-8">
          <Button
            variant="ghost"
            size="icon"
            class="lg:hidden"
            @click="showingNavigation = true"
          >
            <Menu class="size-5" />
          </Button>

          <div class="hidden flex-1 items-center gap-3 md:flex">
            <div
              class="flex h-9 w-full max-w-md items-center gap-2 rounded-md border border-input bg-[#050505] px-3 text-sm text-muted-foreground"
            >
              <Search class="size-4" />
              <span>Search systems, workflows, and keys</span>
            </div>
            <div
              class="flex h-9 items-center gap-2 rounded-full border border-emerald-400/25 bg-emerald-400/10 px-3 text-xs text-emerald-300"
            >
              <span class="size-2 rounded-full bg-emerald-400 shadow-[0_0_12px_rgba(52,211,153,0.8)]" />
              Live
            </div>
          </div>

          <div class="ml-auto flex items-center gap-2">
            <Button variant="outline" size="icon">
              <Bell class="size-4" />
            </Button>

            <Dropdown align="right" width="48">
              <template #trigger>
                <button
                  type="button"
                  class="inline-flex h-9 items-center gap-2 rounded-md border border-border bg-card px-3 text-sm text-muted-foreground transition-colors hover:bg-accent hover:text-foreground"
                >
                  <span
                    class="flex size-5 items-center justify-center rounded bg-primary/15 text-[10px] font-semibold text-primary"
                  >
                    {{ user.name.charAt(0).toUpperCase() }}
                  </span>
                  <span class="hidden max-w-32 truncate sm:inline">
                    {{ user.name }}
                  </span>
                  <ChevronDown class="size-4" />
                </button>
              </template>

              <template #content>
                <DropdownLink :href="route('profile.edit')">Profile</DropdownLink>
                <DropdownLink :href="route('logout')" method="post" as="button">
                  Log Out
                </DropdownLink>
              </template>
            </Dropdown>
          </div>
        </div>
      </header>

      <header v-if="$slots.header" class="border-b border-border">
        <div class="mx-auto max-w-[1440px] px-4 py-6 sm:px-6 lg:px-10">
          <slot name="header" />
        </div>
      </header>

      <main class="mx-auto max-w-[1440px] px-4 py-6 sm:px-6 lg:px-10">
        <slot />
      </main>
    </div>
  </div>
</template>
