-- ===========================================================
--  USER TYPE
-- ===========================================================
CREATE TABLE user_type (
  permission_code VARCHAR(16) PRIMARY KEY,
  display_name VARCHAR(128),
  CONSTRAINT chk_user_type_codes CHECK (
    LOWER(permission_code) IN ('admin', 'customer', 'provider')
  )
);

INSERT INTO
  user_type (permission_code, display_name)
VALUES
  ('admin', 'Administrator'),
  ('customer', 'Customer'),
  ('provider', 'Provider');


-- ===========================================================
--  USER ACCOUNT
-- ===========================================================
CREATE TABLE user_account (
  user_id SERIAL PRIMARY KEY,
  
  --EMIAL AND PASSWORD
  email VARCHAR(128) NOT NULL UNIQUE,
  user_password VARCHAR(255) NOT NULL,

  --PERSONAL INFORMATION
  first_name VARCHAR(128) NOT NULL,
  last_name VARCHAR(128) NOT NULL,
  sex VARCHAR(6) NOT NULL,
  date_of_birth DATE NOT NULL,
  phone_number VARCHAR(20),
  company_name VARCHAR(128),

  --ADDRESS INFORMATION
  billing_address_street_name VARCHAR(128),
  billing_address_street_number VARCHAR(4),
  billing_address_postal_code VARCHAR(10),
  billing_address_country VARCHAR(31),

  --PAYMENT INFORMATION
  default_payment_method VARCHAR(32),

  --ADMINISTRATIVE INFORMATION
  permission_id VARCHAR(16) NOT NULL,
  account_status VARCHAR(20) DEFAULT 'active',

  CONSTRAINT fk_user_permission FOREIGN KEY (permission_id) REFERENCES user_type(permission_code),
  CONSTRAINT chk_user_email_format CHECK (
    email ~* '^[A-Za-z0-9._%+-]+@[A-Za-z0-9.-]+\.[A-Za-z]{2,}$'
  ),
  CONSTRAINT chk_user_email_lowercase CHECK (email = LOWER(email)),
  CONSTRAINT chk_user_phone_format CHECK (
    phone_number IS NULL
    OR phone_number ~* '^\+[0-9]{10,14}$'
  ),
  CONSTRAINT chk_user_dob_age18 CHECK (
    date_of_birth <= (CURRENT_DATE - INTERVAL '18 years')
  ),
  CONSTRAINT chk_user_sex_enum CHECK (LOWER(sex) IN ('male', 'female', 'other')),
  CONSTRAINT chk_user_account_status CHECK (
    (
      permission_id = 'customer'
      AND LOWER(account_status) IN ('active', 'suspended', 'deleted')
    )
    OR (
      permission_id = 'provider'
      AND LOWER(account_status) IN ('pending', 'active', 'rejected', 'suspended')
    )
    OR (
      permission_id = 'admin'
      AND LOWER(account_status) IN ('active', 'suspended', 'deleted')
    )
  )
);

-- ===========================================================
--  EVENT CATEGORY
-- ===========================================================
CREATE TABLE event_category (
  category_id SERIAL PRIMARY KEY,
  category_name VARCHAR(128) NOT NULL UNIQUE
);

INSERT INTO event_category (category_name) VALUES
  ('Concert'),
  ('Sports'),
  ('Theater'),
  ('Festival'),
  ('Comedy'),
  ('Conference'),
  ('Other');

-- ===========================================================
--  EVENT
-- ===========================================================
CREATE TABLE event (
  event_id SERIAL PRIMARY KEY,
  event_name VARCHAR(128) NOT NULL,
  category_id INT NOT NULL,
  event_start_time TIME NOT NULL,
  event_date DATE NOT NULL,
  event_location_name VARCHAR(256) NOT NULL,
  event_country VARCHAR(256) NOT NULL,
  event_city VARCHAR(256) NOT NULL,
  event_postalcode VARCHAR(10) NOT NULL,
  event_street_name VARCHAR(256) NOT NULL,
  event_street_number VARCHAR (5) NOT NULL,
  event_description TEXT NOT NULL,
  total_tickets INT NOT NULL,
  event_status VARCHAR(20) DEFAULT 'active',
  host_id INT NOT NULL,
  event_image VARCHAR(512),
  CONSTRAINT fk_event_host FOREIGN KEY (host_id) REFERENCES user_account(user_id),
  CONSTRAINT fk_event_category FOREIGN KEY (category_id) REFERENCES event_category(category_id),
  CONSTRAINT chk_event_future_datetime CHECK (
    (event_date > CURRENT_DATE)
    OR (
      event_date = CURRENT_DATE
      AND event_start_time >= CURRENT_TIME
    )
  ),
  CONSTRAINT chk_event_total_tickets_positive CHECK (total_tickets > 0),
  CONSTRAINT chk_event_status_enum CHECK (
    LOWER(event_status) IN ('active', 'approved', 'cancelled', 'deleted')
  )
);

-- ===========================================================
--  TICKET TYPE (From the Diagram)
-- ===========================================================
CREATE TABLE ticket_type (
  ticket_type_id SERIAL PRIMARY KEY,
  event_id INT NOT NULL,
  ticket_type_name VARCHAR(128) NOT NULL,
  amount_of_tickets INT NOT NULL,
  price NUMERIC(10, 2) NOT NULL,
  CONSTRAINT fk_tickettype_event FOREIGN KEY (event_id) REFERENCES event(event_id) ON DELETE RESTRICT,
  CONSTRAINT chk_tickettype_amount CHECK (amount_of_tickets > 0),
  CONSTRAINT chk_tickettype_price_positive CHECK (price > 0),
  CONSTRAINT chk_tickettype_enum CHECK (
    LOWER(ticket_type_name) IN ('vip', 'premium', 'regular', 'standard')
  )
);

-- ===========================================================
--  TICKET
-- ===========================================================
CREATE TABLE ticket (
  ticket_id SERIAL PRIMARY KEY,
  event_id INT NOT NULL,
  ticket_type_id INT NOT NULL,
  status VARCHAR(20) DEFAULT 'not sold',
  CONSTRAINT fk_ticket_event FOREIGN KEY (event_id) REFERENCES event(event_id),
  CONSTRAINT fk_ticket_type FOREIGN KEY (ticket_type_id) REFERENCES ticket_type(ticket_type_id),
  CONSTRAINT chk_ticket_status_enum CHECK (
    LOWER(status) IN ('sold', 'revoked', 'invalidated', 'not sold')
  )
);

-- ===========================================================
--  ORDERS
-- ===========================================================
CREATE TABLE orders (
  order_id SERIAL PRIMARY KEY,
  order_date TIMESTAMPTZ DEFAULT NOW(),
  seller_id INT NOT NULL,
  buyer_id INT NOT NULL,
  total_price NUMERIC(12, 2) DEFAULT 0,
  status VARCHAR(20) DEFAULT 'cart',
  expires_at TIMESTAMPTZ,
  CONSTRAINT fk_orders_buyer FOREIGN KEY (buyer_id) REFERENCES user_account(user_id),
  CONSTRAINT fk_orders_seller FOREIGN KEY (seller_id) REFERENCES user_account(user_id),
  CONSTRAINT chk_orders_status_enum CHECK (
    LOWER(status) IN (
      'cart',
      'pending_payment',
      'paid',
      'cancelled',
      'refunded'
    )
  ),
  CONSTRAINT chk_orders_total_price_nonnegative CHECK (total_price >= 0),
  CONSTRAINT chk_orders_date_not_future CHECK (order_date <= NOW()),
  CONSTRAINT chk_orders_no_self_purchase CHECK (buyer_id <> seller_id)
);

-- ===========================================================
--  ORDER–TICKET (junction)
-- ===========================================================
CREATE TABLE order_ticket (
  order_ticket_id SERIAL PRIMARY KEY,
  order_id INT NOT NULL,
  ticket_id INT NOT NULL,
  CONSTRAINT fk_order_ticket_order FOREIGN KEY (order_id) REFERENCES orders(order_id),
  CONSTRAINT fk_order_ticket_ticket FOREIGN KEY (ticket_id) REFERENCES ticket(ticket_id),
  CONSTRAINT uq_order_ticket UNIQUE (order_id, ticket_id)
);

-- ===========================================================
--  REVIEW
-- ===========================================================
CREATE TABLE review (
  customer_id INT,
  event_id INT NOT NULL,
  stars_rating INT NOT NULL,
  text_review TEXT,
  review_date TIMESTAMPTZ DEFAULT NOW(),
  CONSTRAINT pk_review PRIMARY KEY (customer_id, event_id),
  CONSTRAINT fk_review_customer FOREIGN KEY (customer_id) REFERENCES user_account(user_id) ON DELETE SET NULL,
  CONSTRAINT fk_review_event FOREIGN KEY (event_id) REFERENCES event(event_id) ON DELETE RESTRICT,
  CONSTRAINT chk_review_rating_range CHECK (
    stars_rating BETWEEN 1
    AND 5
  ),
  CONSTRAINT chk_review_comment_len CHECK (
    text_review IS NULL
    OR CHAR_LENGTH(text_review) <= 500
  ),
  CONSTRAINT chk_review_date_not_future CHECK (review_date <= NOW())
);

-- ===========================================================
--  WISHLIST
-- ===========================================================
CREATE TABLE wishlist (
  customer_id INT NOT NULL,
  event_id INT NOT NULL,
  CONSTRAINT pk_wishlist PRIMARY KEY (customer_id, event_id),
  CONSTRAINT fk_wishlist_customer FOREIGN KEY (customer_id) REFERENCES user_account(user_id) ON DELETE CASCADE,
  CONSTRAINT fk_wishlist_event FOREIGN KEY (event_id) REFERENCES event(event_id) ON DELETE CASCADE
);

-- ===========================================================
--  PROVIDER BANK DETAILS
-- ===========================================================
CREATE TABLE provider_bank_details (
  bank_detail_id SERIAL PRIMARY KEY,
  provider_id INT NOT NULL UNIQUE,
  payment_method VARCHAR(64) NOT NULL,
  bank_account_number VARCHAR(128) NOT NULL,
  bank_name VARCHAR(128),
  account_holder_name VARCHAR(128),
  swift_bic VARCHAR(32),
  iban VARCHAR(64),
  created_at TIMESTAMPTZ DEFAULT NOW(),
  updated_at TIMESTAMPTZ DEFAULT NOW(),
  CONSTRAINT fk_provider_bank_provider FOREIGN KEY (provider_id) REFERENCES user_account(user_id) ON DELETE CASCADE,
  CONSTRAINT chk_payment_method_enum CHECK (
    LOWER(payment_method) IN ('bank_transfer', 'sepa', 'wire', 'paypal')
  )
);

-- ===========================================================
--  CUSTOMER BANK DETAILS
-- ===========================================================
CREATE TABLE customer_bank_details (
  bank_detail_id SERIAL PRIMARY KEY,
  customer_id INT NOT NULL UNIQUE,
  payment_method VARCHAR(64) NOT NULL,
  bank_account_number VARCHAR(128) NOT NULL,
  bank_name VARCHAR(128),
  account_holder_name VARCHAR(128),
  swift_bic VARCHAR(32),
  iban VARCHAR(64),
  created_at TIMESTAMPTZ DEFAULT NOW(),
  updated_at TIMESTAMPTZ DEFAULT NOW(),
  CONSTRAINT fk_customer_bank_customer FOREIGN KEY (customer_id) REFERENCES user_account(user_id) ON DELETE CASCADE,
  CONSTRAINT chk_customer_payment_method_enum CHECK (
    LOWER(payment_method) IN ('bank_transfer', 'sepa', 'wire', 'paypal', 'credit_card')
  )
);

-- ===========================================================
--  CONTACT FORM SUBMISSIONS
-- ===========================================================
CREATE TABLE contact_form (
  contact_id SERIAL PRIMARY KEY,
  name VARCHAR(128) NOT NULL,
  email VARCHAR(128) NOT NULL,
  message TEXT NOT NULL,
  submitted_at TIMESTAMPTZ DEFAULT NOW(),
  CONSTRAINT chk_contact_email_format CHECK (
    email ~* '^[A-Za-z0-9._%+-]+@[A-Za-z0-9.-]+\.[A-Za-z]{2,}$'
  )
);

-- ===========================================================
--  CONTACT FORM SUBMISSIONS
-- ===========================================================
CREATE TABLE contact_form (
  contact_id SERIAL PRIMARY KEY,
  name VARCHAR(128) NOT NULL,
  email VARCHAR(128) NOT NULL,
  message TEXT NOT NULL,
  submitted_at TIMESTAMPTZ DEFAULT NOW(),
  CONSTRAINT chk_contact_email_format CHECK (
    email ~* '^[A-Za-z0-9._%+-]+@[A-Za-z0-9.-]+\.[A-Za-z]{2,}$'
  )
);

-- ===========================================================
--  PAYMENT
-- ===========================================================
CREATE TABLE payment (
  payment_id SERIAL PRIMARY KEY,
  payment_method VARCHAR(128) NOT NULL,
  bank_account VARCHAR(128),
  payment_date DATE DEFAULT CURRENT_DATE,
  sent_daytime TIMESTAMPTZ DEFAULT NOW(),
  received_daytime TIMESTAMPTZ,
  approved_status VARCHAR(16) DEFAULT 'pending',
  total_amount NUMERIC(10, 2) NOT NULL,
  user_id INT NOT NULL,
  order_id INT NOT NULL,
  CONSTRAINT fk_payment_user FOREIGN KEY (user_id) REFERENCES user_account(user_id),
  CONSTRAINT fk_payment_order FOREIGN KEY (order_id) REFERENCES orders(order_id),
  CONSTRAINT chk_payment_timing CHECK (
    received_daytime IS NULL
    OR received_daytime >= sent_daytime
  ),
  CONSTRAINT chk_payment_sent_not_future CHECK (sent_daytime <= NOW()),
  CONSTRAINT chk_payment_status_enum CHECK (
    LOWER(approved_status) IN ('pending', 'approved', 'rejected', 'cancelled')
  ),
  CONSTRAINT chk_payment_amount_positive CHECK (total_amount > 0)
);

-- ===========================================================
--  INDEXES FOR PERFORMANCE
-- ===========================================================
CREATE INDEX idx_event_date ON event(event_date);
CREATE INDEX idx_event_category ON event(category_id);
CREATE INDEX idx_event_city ON event(event_city);
CREATE INDEX idx_ticket_status ON ticket(status);
CREATE INDEX idx_ticket_event ON ticket(event_id);
CREATE INDEX idx_order_buyer ON orders(buyer_id);
CREATE INDEX idx_order_status ON orders(status);
CREATE INDEX idx_user_email ON user_account(email);

-- ===========================================================
--  INVENTORY CHECK TRIGGER
--  Prevents selling more tickets than available
-- ===========================================================
CREATE OR REPLACE FUNCTION check_ticket_inventory()
RETURNS TRIGGER AS $$
DECLARE
  total_allowed INT;
  total_sold INT;
BEGIN
  -- Get the max tickets allowed for this ticket type
  SELECT amount_of_tickets INTO total_allowed
  FROM ticket_type
  WHERE ticket_type_id = NEW.ticket_type_id;
  
  -- Count how many tickets of this type are already sold or in cart
  SELECT COUNT(*) INTO total_sold
  FROM ticket
  WHERE ticket_type_id = NEW.ticket_type_id
    AND status IN ('sold', 'not sold');
  
  -- Check if we're exceeding inventory
  IF total_sold >= total_allowed THEN
    RAISE EXCEPTION 'Cannot create ticket: inventory limit reached for this ticket type';
  END IF;
  
  RETURN NEW;
END;
$$ LANGUAGE plpgsql;

CREATE TRIGGER trg_check_ticket_inventory
  BEFORE INSERT ON ticket
  FOR EACH ROW
  EXECUTE FUNCTION check_ticket_inventory();

-- ===========================================================
--  PREVENT DOUBLE TICKET SALE TRIGGER
--  Ensures a ticket can't be sold twice
-- ===========================================================
CREATE OR REPLACE FUNCTION prevent_double_ticket_sale()
RETURNS TRIGGER AS $$
BEGIN
  -- Check if ticket is already sold
  IF (SELECT status FROM ticket WHERE ticket_id = NEW.ticket_id) = 'sold' THEN
    RAISE EXCEPTION 'Ticket % is already sold', NEW.ticket_id;
  END IF;
  RETURN NEW;
END;
$$ LANGUAGE plpgsql;

CREATE TRIGGER trg_prevent_double_sale
  BEFORE INSERT ON order_ticket
  FOR EACH ROW
  EXECUTE FUNCTION prevent_double_ticket_sale();

-- ===========================================================
--  AGE VERIFICATION TRIGGER
--  Ensures users are at least 18 years old
-- ===========================================================
CREATE OR REPLACE FUNCTION check_user_age()
RETURNS TRIGGER AS $$
BEGIN
  -- Check if user is at least 18 years old
  IF NEW.date_of_birth > (CURRENT_DATE - INTERVAL '18 years') THEN
    RAISE EXCEPTION 'User must be at least 18 years old. Date of birth: %, minimum allowed: %', 
      NEW.date_of_birth, 
      (CURRENT_DATE - INTERVAL '18 years')::DATE;
  END IF;
  
  RETURN NEW;
END;
$$ LANGUAGE plpgsql;

CREATE TRIGGER trg_check_user_age
  BEFORE INSERT OR UPDATE OF date_of_birth ON user_account
  FOR EACH ROW
  EXECUTE FUNCTION check_user_age();

-- ===========================================================
--  TOTAL TICKETS VALIDATION TRIGGER
--  Ensures total_tickets is positive for events
-- ===========================================================
CREATE OR REPLACE FUNCTION check_total_tickets()
RETURNS TRIGGER AS $$
BEGIN
  -- Check if total_tickets is positive
  IF NEW.total_tickets <= 0 THEN
    RAISE EXCEPTION 'Total tickets must be greater than 0. Provided value: %', NEW.total_tickets;
  END IF;
  
  RETURN NEW;
END;
$$ LANGUAGE plpgsql;

CREATE TRIGGER trg_check_total_tickets
  BEFORE INSERT OR UPDATE OF total_tickets ON event
  FOR EACH ROW
  EXECUTE FUNCTION check_total_tickets();

-- ===========================================================
--  TICKET PRICE VALIDATION TRIGGER
--  Ensures ticket price is positive
-- ===========================================================
CREATE OR REPLACE FUNCTION check_ticket_price()
RETURNS TRIGGER AS $$
BEGIN
  -- Check if price is positive
  IF NEW.price <= 0 THEN
    RAISE EXCEPTION 'Ticket price must be greater than 0. Provided value: %', NEW.price;
  END IF;
  
  RETURN NEW;
END;
$$ LANGUAGE plpgsql;

CREATE TRIGGER trg_check_ticket_price
  BEFORE INSERT OR UPDATE OF price ON ticket_type
  FOR EACH ROW
  EXECUTE FUNCTION check_ticket_price();

-- ===========================================================
--  PASSWORD HASHING (HYBRID APPROACH)
--  Primary: Argon2id hashing in PHP application layer
--  Fallback: Bcrypt hashing in database trigger
-- ===========================================================
CREATE EXTENSION IF NOT EXISTS pgcrypto;

CREATE OR REPLACE FUNCTION hash_password()
RETURNS TRIGGER AS $$
BEGIN
  -- Check if already hashed (Argon2id starts with $argon2id$, bcrypt with $2)
  IF NEW.user_password !~ '^\$(argon2id?|2[aby])\$' THEN
    -- Not hashed yet, use bcrypt as fallback
    NEW.user_password := crypt(NEW.user_password, gen_salt('bf', 10));
  END IF;
  RETURN NEW;
END;
$$ LANGUAGE plpgsql;

CREATE TRIGGER trg_hash_password
  BEFORE INSERT OR UPDATE OF user_password ON user_account
  FOR EACH ROW
  EXECUTE FUNCTION hash_password();

-- ===========================================================
--  BANK DATA VALIDATION (Simplified)
--  Triggers for provider_bank_details and customer_bank_details
-- ===========================================================
-- Note: simplified checks only enforce length and allow alphanumeric characters.

CREATE OR REPLACE FUNCTION validate_bank_details()
RETURNS TRIGGER AS $$
DECLARE
  pm TEXT;
BEGIN
  pm := LOWER(COALESCE(NEW.payment_method, ''));
  IF pm = '' THEN
    RAISE EXCEPTION 'payment_method is required';
  END IF;

  IF NEW.bank_name IS NOT NULL AND LENGTH(TRIM(NEW.bank_name)) < 2 THEN
    RAISE EXCEPTION 'bank_name must have at least 2 characters';
  END IF;
  IF NEW.account_holder_name IS NOT NULL AND LENGTH(TRIM(NEW.account_holder_name)) < 2 THEN
    RAISE EXCEPTION 'account_holder_name must have at least 2 characters';
  END IF;

  IF pm = 'sepa' THEN
    -- IBAN: 15-34 alphanumeric, no special characters
    IF NEW.iban IS NULL OR UPPER(REGEXP_REPLACE(NEW.iban, '\\s+', '', 'g')) !~ '^[A-Z0-9]{15,34}$' THEN
      RAISE EXCEPTION 'IBAN must be 15-34 alphanumeric characters';
    END IF;
    IF NEW.account_holder_name IS NULL OR TRIM(NEW.account_holder_name) = '' THEN
      RAISE EXCEPTION 'Account holder name required for SEPA';
    END IF;
    IF NEW.bank_account_number IS NULL OR TRIM(NEW.bank_account_number) = '' THEN
      NEW.bank_account_number := NEW.iban;
    END IF;

  ELSIF pm = 'wire' THEN
    IF NEW.bank_name IS NULL OR TRIM(NEW.bank_name) = '' THEN
      RAISE EXCEPTION 'Bank name required for wire';
    END IF;
    -- SWIFT/BIC: 8 or 11 alphanumeric, no special characters
    IF NEW.swift_bic IS NULL OR UPPER(NEW.swift_bic) !~ '^[A-Z0-9]{8}([A-Z0-9]{3})?$' THEN
      RAISE EXCEPTION 'SWIFT/BIC must be 8 or 11 alphanumeric characters';
    END IF;
    -- Account number: 6-34 alphanumeric, no special characters
    IF NEW.bank_account_number IS NULL OR UPPER(REGEXP_REPLACE(NEW.bank_account_number, '\\s+', '', 'g')) !~ '^[A-Z0-9]{6,34}$' THEN
      RAISE EXCEPTION 'Account number must be 6-34 alphanumeric characters';
    END IF;

  ELSIF pm = 'bank_transfer' THEN
    IF NEW.bank_name IS NULL OR TRIM(NEW.bank_name) = '' THEN
      RAISE EXCEPTION 'Bank name required for bank transfer';
    END IF;
    IF NEW.account_holder_name IS NULL OR TRIM(NEW.account_holder_name) = '' THEN
      RAISE EXCEPTION 'Account holder name required for bank transfer';
    END IF;
    -- Account number: 6-34 alphanumeric, no special characters
    IF NEW.bank_account_number IS NULL OR UPPER(REGEXP_REPLACE(NEW.bank_account_number, '\\s+', '', 'g')) !~ '^[A-Z0-9]{6,34}$' THEN
      RAISE EXCEPTION 'Account number must be 6-34 alphanumeric characters';
    END IF;

  ELSIF pm = 'credit_card' THEN
    -- Card number: 12-19 digits, no special characters
    IF NEW.bank_account_number IS NULL OR REGEXP_REPLACE(NEW.bank_account_number, '\\s+', '', 'g') !~ '^[0-9]{12,19}$' THEN
      RAISE EXCEPTION 'Card number must be 12-19 digits';
    END IF;

  ELSIF pm = 'paypal' THEN
    -- Identifier must be an email
    IF NEW.bank_account_number IS NULL OR NEW.bank_account_number !~* '^[A-Za-z0-9._%+-]+@[A-Za-z0-9.-]+\.[A-Za-z]{2,}$' THEN
      RAISE EXCEPTION 'PayPal identifier must be a valid email address';
    END IF;

  ELSE
    RAISE EXCEPTION 'Unsupported payment method %', NEW.payment_method;
  END IF;

  RETURN NEW;
END;
$$ LANGUAGE plpgsql;

DROP TRIGGER IF EXISTS trg_validate_provider_bank_details ON provider_bank_details;
CREATE TRIGGER trg_validate_provider_bank_details
BEFORE INSERT OR UPDATE ON provider_bank_details
FOR EACH ROW EXECUTE FUNCTION validate_bank_details();

DROP TRIGGER IF EXISTS trg_validate_customer_bank_details ON customer_bank_details;
CREATE TRIGGER trg_validate_customer_bank_details
BEFORE INSERT OR UPDATE ON customer_bank_details
FOR EACH ROW EXECUTE FUNCTION validate_bank_details();