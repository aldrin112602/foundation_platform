<script setup lang="ts">
import AuthenticatedLayout from "@/Layouts/AuthenticatedLayout.vue";
import { Badge } from "@/Components/ui/badge";
import { Button } from "@/Components/ui/button";
import {
  Table,
  TableBody,
  TableCell,
  TableHead,
  TableHeader,
  TableRow,
} from "@/Components/ui/table";
import { Head } from "@inertiajs/vue3";
import {
  Activity,
  ArrowUpRight,
  Check,
  CircleDashed,
  Cpu,
  Database,
  Download,
  GitBranch,
  KeyRound,
  LockKeyhole,
  MoreHorizontal,
  Plus,
  ShieldCheck,
} from "lucide-vue-next";

const metrics = [
  {
    label: "Request Throughput",
    value: "2.48M",
    delta: "+18.4%",
    tone: "text-emerald-300",
    icon: Activity,
  },
  {
    label: "Median Latency",
    value: "84ms",
    delta: "-12.7%",
    tone: "text-primary",
    icon: Cpu,
  },
  {
    label: "Policy Coverage",
    value: "97.2%",
    delta: "+4.1%",
    tone: "text-secondary",
    icon: ShieldCheck,
  },
  {
    label: "Data Sync Health",
    value: "99.98%",
    delta: "Live",
    tone: "text-emerald-300",
    icon: Database,
  },
];

const services = [
  {
    name: "Identity Mesh",
    owner: "Platform Security",
    status: "Healthy",
    latency: "42ms",
    requests: "721k",
  },
  {
    name: "Billing Events",
    owner: "Revenue Systems",
    status: "Review",
    latency: "118ms",
    requests: "386k",
  },
  {
    name: "Data Warehouse",
    owner: "Analytics Core",
    status: "Healthy",
    latency: "65ms",
    requests: "942k",
  },
  {
    name: "Workflow Runner",
    owner: "Automation",
    status: "Warning",
    latency: "231ms",
    requests: "154k",
  },
];

const permissions = [
  { role: "Admin", deploy: true, audit: true, keys: true, data: true },
  { role: "Operator", deploy: true, audit: true, keys: false, data: true },
  { role: "Analyst", deploy: false, audit: true, keys: false, data: true },
  { role: "Viewer", deploy: false, audit: true, keys: false, data: false },
];

const nodes = [
  { label: "Ingest", value: "1.2GB/s", active: true },
  { label: "Validate", value: "99.9%", active: true },
  { label: "Transform", value: "312 jobs", active: true },
  { label: "Publish", value: "18 targets", active: false },
];
</script>

<template>
  <Head title="Dashboard" />

  <AuthenticatedLayout>
    <template #header>
      <div class="flex flex-col gap-4 md:flex-row md:items-end md:justify-between">
        <div>
          <div class="font-mono text-xs uppercase tracking-[0.12em] text-primary">
            Enterprise Control Plane
          </div>
          <h1 class="mt-2 text-3xl font-semibold leading-tight tracking-[-0.03em] text-foreground">
            Foundation Platform
          </h1>
          <p class="mt-2 max-w-2xl text-sm leading-6 text-muted-foreground">
            Operational health, workflow control, and access posture for core infrastructure.
          </p>
        </div>

        <div class="flex flex-wrap items-center gap-2">
          <Button variant="outline">
            <Download class="size-4" />
            Export
          </Button>
          <Button>
            <Plus class="size-4" />
            New Workflow
          </Button>
        </div>
      </div>
    </template>

    <div class="space-y-6">
      <section class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <article
          v-for="metric in metrics"
          :key="metric.label"
          class="rounded-lg border border-border bg-card p-4"
        >
          <div class="flex items-center justify-between gap-3">
            <div class="text-sm text-muted-foreground">{{ metric.label }}</div>
            <div class="rounded-md border border-border bg-muted p-2" :class="metric.tone">
              <component :is="metric.icon" class="size-4" />
            </div>
          </div>
          <div class="mt-5 flex items-end justify-between gap-3">
            <div class="font-mono text-3xl font-semibold tracking-normal">
              {{ metric.value }}
            </div>
            <Badge variant="outline" :class="metric.tone">
              {{ metric.delta }}
            </Badge>
          </div>
        </article>
      </section>

      <section class="grid gap-6 xl:grid-cols-[minmax(0,1.55fr)_minmax(360px,0.95fr)]">
        <div class="rounded-lg border border-border bg-card">
          <div class="flex items-center justify-between gap-4 border-b border-border p-4">
            <div>
              <h2 class="text-base font-semibold">System Throughput</h2>
              <p class="mt-1 text-sm text-muted-foreground">Seven-day request volume and error pressure.</p>
            </div>
            <Badge>
              <span class="size-1.5 rounded-full bg-primary" />
              Streaming
            </Badge>
          </div>

          <div class="p-4">
            <div class="h-64 rounded-md border border-border bg-[#050505] p-4">
              <div class="flex h-full items-end gap-2">
                <div
                  v-for="height in [42, 55, 48, 70, 62, 84, 77, 92, 73, 89, 96, 88]"
                  :key="height"
                  class="min-w-0 flex-1 rounded-t bg-primary/80"
                  :style="{ height: `${height}%` }"
                />
              </div>
            </div>
          </div>
        </div>

        <div class="rounded-lg border border-border bg-card">
          <div class="border-b border-border p-4">
            <h2 class="text-base font-semibold">Workflow Nodes</h2>
            <p class="mt-1 text-sm text-muted-foreground">Validation path for production publishes.</p>
          </div>

          <div class="space-y-3 p-4">
            <div
              v-for="(node, index) in nodes"
              :key="node.label"
              class="relative rounded-md border border-border bg-[#050505] p-3"
            >
              <div
                v-if="index < nodes.length - 1"
                class="absolute -bottom-3 left-6 h-3 border-l border-border"
              />
              <div class="flex items-center justify-between gap-3">
                <div class="flex items-center gap-3">
                  <span
                    :class="[
                      'flex size-7 items-center justify-center rounded-full border',
                      node.active
                        ? 'border-emerald-400/30 bg-emerald-400/10 text-emerald-300'
                        : 'border-amber-400/30 bg-amber-400/10 text-amber-300',
                    ]"
                  >
                    <Check v-if="node.active" class="size-4" />
                    <CircleDashed v-else class="size-4" />
                  </span>
                  <div>
                    <div class="text-sm font-medium">{{ node.label }}</div>
                    <div class="font-mono text-xs text-muted-foreground">
                      {{ node.value }}
                    </div>
                  </div>
                </div>
                <GitBranch class="size-4 text-muted-foreground" />
              </div>
            </div>
          </div>
        </div>
      </section>

      <section class="grid gap-6 xl:grid-cols-[minmax(360px,0.9fr)_minmax(0,1.6fr)]">
        <div class="rounded-lg border border-border bg-card">
          <div class="flex items-center justify-between border-b border-border p-4">
            <div>
              <h2 class="text-base font-semibold">Permission Matrix</h2>
              <p class="mt-1 text-sm text-muted-foreground">Role access across high-risk controls.</p>
            </div>
            <LockKeyhole class="size-4 text-primary" />
          </div>

          <div class="overflow-x-auto p-4">
            <div class="grid min-w-[420px] grid-cols-[1.2fr_repeat(4,0.8fr)] text-sm">
              <div class="pb-3 text-xs uppercase tracking-[0.02em] text-muted-foreground/70">Role</div>
              <div class="pb-3 text-center text-xs uppercase tracking-[0.02em] text-muted-foreground/70">Deploy</div>
              <div class="pb-3 text-center text-xs uppercase tracking-[0.02em] text-muted-foreground/70">Audit</div>
              <div class="pb-3 text-center text-xs uppercase tracking-[0.02em] text-muted-foreground/70">Keys</div>
              <div class="pb-3 text-center text-xs uppercase tracking-[0.02em] text-muted-foreground/70">Data</div>

              <template v-for="row in permissions" :key="row.role">
                <div class="border-t border-border py-3 font-medium">{{ row.role }}</div>
                <div
                  v-for="key in ['deploy', 'audit', 'keys', 'data']"
                  :key="`${row.role}-${key}`"
                  class="flex items-center justify-center border-t border-border py-3"
                >
                  <span
                    :class="[
                      'flex size-5 items-center justify-center rounded border',
                      row[key as keyof typeof row]
                        ? 'border-primary/35 bg-primary/15 text-primary'
                        : 'border-border bg-muted text-muted-foreground',
                    ]"
                  >
                    <Check v-if="row[key as keyof typeof row]" class="size-3" />
                  </span>
                </div>
              </template>
            </div>
          </div>
        </div>

        <div class="rounded-lg border border-border bg-card">
          <div class="flex items-center justify-between gap-4 border-b border-border p-4">
            <div>
              <h2 class="text-base font-semibold">Service Registry</h2>
              <p class="mt-1 text-sm text-muted-foreground">Critical services sorted by production traffic.</p>
            </div>
            <Button variant="ghost" size="icon">
              <MoreHorizontal class="size-4" />
            </Button>
          </div>

          <Table>
            <TableHeader>
              <TableRow>
                <TableHead>Service</TableHead>
                <TableHead>Owner</TableHead>
                <TableHead>Status</TableHead>
                <TableHead>Latency</TableHead>
                <TableHead class="text-right">Requests</TableHead>
              </TableRow>
            </TableHeader>
            <TableBody>
              <TableRow v-for="service in services" :key="service.name">
                <TableCell>
                  <div class="flex items-center gap-3">
                    <span class="flex size-8 items-center justify-center rounded-md border border-border bg-muted">
                      <KeyRound class="size-4 text-primary" />
                    </span>
                    <div>
                      <div class="font-medium">{{ service.name }}</div>
                      <div class="font-mono text-xs text-muted-foreground">
                        svc.{{ service.name.toLowerCase().replaceAll(" ", "-") }}
                      </div>
                    </div>
                  </div>
                </TableCell>
                <TableCell class="text-muted-foreground">{{ service.owner }}</TableCell>
                <TableCell>
                  <Badge
                    :variant="service.status === 'Healthy' ? 'default' : 'outline'"
                    :class="[
                      service.status === 'Warning' ? 'border-amber-400/30 bg-amber-400/10 text-amber-300' : '',
                      service.status === 'Review' ? 'border-secondary/30 bg-secondary/10 text-secondary' : '',
                    ]"
                  >
                    {{ service.status }}
                  </Badge>
                </TableCell>
                <TableCell class="font-mono text-muted-foreground">{{ service.latency }}</TableCell>
                <TableCell class="text-right font-mono">
                  <span class="inline-flex items-center gap-1">
                    {{ service.requests }}
                    <ArrowUpRight class="size-3 text-emerald-300" />
                  </span>
                </TableCell>
              </TableRow>
            </TableBody>
          </Table>
        </div>
      </section>
    </div>
  </AuthenticatedLayout>
</template>
