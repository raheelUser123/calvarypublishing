-- Calvary Publishers — Supabase schema
-- Run in Supabase SQL editor (or `supabase db push`).

create extension if not exists pgcrypto;

create table if not exists public.leads (
    id                uuid primary key default gen_random_uuid(),
    created_at        timestamptz not null default now(),
    updated_at        timestamptz not null default now(),
    form_type         text not null default 'lead',
    name              text not null,
    email             text not null,
    phone             text,
    service           text,
    budget            text,
    manuscript_status text,
    message           text,
    source_page       text,
    landing_page      text,
    referrer          text,
    utm               jsonb not null default '{}'::jsonb,
    ip_address        text,
    user_agent        text,
    status            text not null default 'new'
                      check (status in ('new','contacted','qualified','proposal','won','lost','spam')),
    notes             text
);

create index if not exists leads_created_at_idx on public.leads (created_at desc);
create index if not exists leads_status_idx     on public.leads (status);
create index if not exists leads_email_idx      on public.leads (lower(email));

create table if not exists public.newsletter_subscribers (
    id          uuid primary key default gen_random_uuid(),
    created_at  timestamptz not null default now(),
    email       text not null unique,
    source_page text,
    ip_address  text
);

-- keep updated_at fresh
create or replace function public.set_updated_at() returns trigger
language plpgsql set search_path = '' as $$
begin
  new.updated_at = now();
  return new;
end $$;

drop trigger if exists leads_set_updated_at on public.leads;
create trigger leads_set_updated_at before update on public.leads
for each row execute function public.set_updated_at();

-- Row Level Security: ON with NO public policies.
-- The PHP backend uses the service_role key (bypasses RLS); anon/public clients get nothing.
alter table public.leads                  enable row level security;
alter table public.newsletter_subscribers enable row level security;
revoke all on public.leads, public.newsletter_subscribers from anon, authenticated;
