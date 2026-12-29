-- Idempotent upgrade for the PostgreSQL deployment. Run as the private schema owner.
BEGIN;
SELECT pg_advisory_xact_lock(15421431, 1);
CREATE TABLE IF NOT EXISTS whatsjet.crm_bridges (
    vendor_id bigint PRIMARY KEY REFERENCES whatsjet.vendors(_id) ON DELETE CASCADE,
    token_hash char(64),
    key_changed_at timestamptz NOT NULL DEFAULT now(),
    last_sync_at timestamptz,
    last_source varchar(12),
    created_count bigint NOT NULL DEFAULT 0,
    matched_count bigint NOT NULL DEFAULT 0
);
CREATE TABLE IF NOT EXISTS whatsjet.crm_receipts (
    vendor_id bigint NOT NULL REFERENCES whatsjet.crm_bridges(vendor_id) ON DELETE CASCADE,
    event_digest char(64) NOT NULL,
    payload_digest char(64) NOT NULL,
    received_at timestamptz NOT NULL DEFAULT now(),
    PRIMARY KEY (vendor_id, event_digest)
);
CREATE INDEX IF NOT EXISTS crm_receipt_age ON whatsjet.crm_receipts (vendor_id, received_at);
REVOKE ALL ON whatsjet.crm_bridges, whatsjet.crm_receipts FROM PUBLIC;
ALTER TABLE whatsjet.crm_bridges ENABLE ROW LEVEL SECURITY;
ALTER TABLE whatsjet.crm_receipts ENABLE ROW LEVEL SECURITY;
COMMIT;
