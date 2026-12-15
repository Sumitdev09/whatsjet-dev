-- Additional private state for diskless preview deployments. Executed as whatsjet_app.
CREATE TABLE whatsjet.render_keys (
    id smallint PRIMARY KEY CHECK (id = 1),
    sealed_key text NOT NULL
);
ALTER TABLE whatsjet.render_keys ENABLE ROW LEVEL SECURITY;

CREATE TABLE whatsjet.sessions (
    id varchar(255) PRIMARY KEY,
    user_id bigint,
    ip_address varchar(45),
    user_agent text,
    payload text NOT NULL,
    last_activity integer NOT NULL
);
CREATE INDEX ON whatsjet.sessions (last_activity);
CREATE INDEX ON whatsjet.sessions (user_id);
ALTER TABLE whatsjet.sessions ENABLE ROW LEVEL SECURITY;
