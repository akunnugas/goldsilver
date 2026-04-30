-- PostgreSQL DDL based on the provided ERD
-- Note: `*_ids []` are modeled as BIGINT[] arrays as shown in the diagram.

BEGIN;

-- 1) rating_question
CREATE TABLE IF NOT EXISTS rating_question (
    id BIGSERIAL PRIMARY KEY,
    question TEXT NOT NULL,
    question_description TEXT,
    question_type VARCHAR(50) NOT NULL,
    question_category VARCHAR(100),
    position_order INTEGER NOT NULL DEFAULT 0,
    created_at TIMESTAMPTZ NOT NULL DEFAULT NOW(),
    created_by VARCHAR(150),
    updated_at TIMESTAMPTZ NOT NULL DEFAULT NOW(),
    updated_by VARCHAR(150),
    deleted_at TIMESTAMPTZ,
    deleted_by VARCHAR(150)
);

-- 2) client_module_rating_settings
CREATE TABLE IF NOT EXISTS client_module_rating_settings (
    id BIGSERIAL PRIMARY KEY,
    module_code VARCHAR(100) NOT NULL UNIQUE,
    is_rating_enabled BOOLEAN NOT NULL DEFAULT TRUE,
    rating_start_month SMALLINT NOT NULL CHECK (rating_start_month BETWEEN 1 AND 12),
    window_duration INTEGER NOT NULL CHECK (window_duration > 0),
    rating_frequency VARCHAR(50) NOT NULL,
    rating_group_role_ids BIGINT[] DEFAULT '{}',
    created_at TIMESTAMPTZ NOT NULL DEFAULT NOW(),
    updated_at TIMESTAMPTZ NOT NULL DEFAULT NOW(),
    deleted_at TIMESTAMPTZ
);

-- 3) rating_group_role
CREATE TABLE IF NOT EXISTS rating_group_role (
    id BIGSERIAL PRIMARY KEY,
    name_group VARCHAR(150) NOT NULL,
    roles TEXT[] NOT NULL DEFAULT '{}',
    question_default_ids BIGINT[] DEFAULT '{}',
    question_override_ids BIGINT[] DEFAULT '{}',
    is_override BOOLEAN NOT NULL DEFAULT FALSE,
    created_at TIMESTAMPTZ NOT NULL DEFAULT NOW(),
    updated_at TIMESTAMPTZ NOT NULL DEFAULT NOW(),
    deleted_at TIMESTAMPTZ
);

-- 4) rating_question_config
CREATE TABLE IF NOT EXISTS rating_question_config (
    id BIGSERIAL PRIMARY KEY,
    name_config VARCHAR(150) NOT NULL UNIQUE,
    value_config TEXT,
    created_at TIMESTAMPTZ NOT NULL DEFAULT NOW(),
    updated_at TIMESTAMPTZ NOT NULL DEFAULT NOW(),
    deleted_at TIMESTAMPTZ
);

-- 5) rating_question_answer
CREATE TABLE IF NOT EXISTS rating_question_answer (
    id BIGSERIAL PRIMARY KEY,
    rating_question_id BIGINT NOT NULL,
    module_code VARCHAR(100) NOT NULL,
    client_id BIGINT NOT NULL,
    value TEXT,
    username VARCHAR(150),
    email VARCHAR(255),
    role VARCHAR(100),
    created_at TIMESTAMPTZ NOT NULL DEFAULT NOW(),
    updated_at TIMESTAMPTZ NOT NULL DEFAULT NOW(),
    deleted_at TIMESTAMPTZ,

    CONSTRAINT fk_rqa_question
        FOREIGN KEY (rating_question_id)
        REFERENCES rating_question(id)
        ON UPDATE CASCADE
        ON DELETE RESTRICT,

    CONSTRAINT fk_rqa_module_code
        FOREIGN KEY (module_code)
        REFERENCES client_module_rating_settings(module_code)
        ON UPDATE CASCADE
        ON DELETE RESTRICT
);

-- Helpful indexes
CREATE INDEX IF NOT EXISTS idx_rqa_rating_question_id
    ON rating_question_answer (rating_question_id);

CREATE INDEX IF NOT EXISTS idx_rqa_module_code
    ON rating_question_answer (module_code);

CREATE INDEX IF NOT EXISTS idx_rqa_client_id
    ON rating_question_answer (client_id);

CREATE INDEX IF NOT EXISTS idx_rating_question_deleted_at
    ON rating_question (deleted_at);

CREATE INDEX IF NOT EXISTS idx_client_module_rating_settings_deleted_at
    ON client_module_rating_settings (deleted_at);

CREATE INDEX IF NOT EXISTS idx_rating_group_role_deleted_at
    ON rating_group_role (deleted_at);

CREATE INDEX IF NOT EXISTS idx_rating_question_config_deleted_at
    ON rating_question_config (deleted_at);

CREATE INDEX IF NOT EXISTS idx_rating_question_answer_deleted_at
    ON rating_question_answer (deleted_at);

COMMIT;